<?php

namespace App\Http\Controllers\Dashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservation;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\User;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Status;
use App\Models\ActivityLog;
use App\Models\Guest;
use App\Models\PaymentReceipt;
use App\Services\StatusService;
use Carbon\Carbon;
use Auth;
use File;
use Validator;

class Reservations extends Controller
{


    /**
     * Show the middleware dashboard Super-Admin.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function __construct()
    {
        // $this->middleware(['auth','role_or_permission:Super-Admin|edit articles']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Event::with('eventCategory', 'status');

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->get('status_id'));
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        if ($request->get('export') === 'csv') {
            return $this->exportReservationsCsv($query->orderBy('created_at', 'desc')->get());
        }

        $perPage = (int) $request->get('per_page', 10);
        $allowed = [10, 25, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 10;
        }
        $Reservations = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        $perPageOptions = $allowed;
        $Statuses = Status::all();
        return view('Dashboard.Reservations.index', compact('Reservations', 'perPageOptions', 'perPage', 'Statuses'));
    }

    protected function exportReservationsCsv($items)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="reservations-' . date('Y-m-d') . '.csv"',
        ];
        $callback = function () use ($items) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, [__('No.'), __('Event Name'), __('Category'), __('Status'), __('Created')]);
            foreach ($items as $i => $e) {
                fputcsv($out, [
                    $i + 1,
                    $e->event_name ?? '',
                    $e->eventCategory->event_category_name ?? '',
                    $e->status->status_name ?? '',
                    $e->created_at ? $e->created_at->format('Y-m-d H:i') : '',
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // GET dashboardRoles create
        return view('Dashboard.Reservations.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Reservasi dibuat dari front (Event Planner / Pilih Paket). Dashboard hanya list & edit.
        return redirect()->route('Reservations.index')
            ->with('info', __('Create reservation from the website (Event Planner or Package Program).'));
    }

    /**
     * Return reservation detail HTML for modal (same content structure as email).
     *
     * @param  int  $id  event_id
     * @return \Illuminate\Http\Response
     */
    public function detail($id)
    {
        $event = Event::findOrFail($id);
        $data = $this->getReservationAndUserData($event);
        $user = $data['user'];

        $userPhone = $user['phone_number'] ?? '';
        $phoneForWa = preg_replace('/\D/', '', $userPhone);
        if ($phoneForWa !== '' && substr($phoneForWa, 0, 1) === '0') {
            $phoneForWa = '62' . substr($phoneForWa, 1);
        } elseif ($phoneForWa !== '' && substr($phoneForWa, 0, 2) !== '62') {
            $phoneForWa = '62' . $phoneForWa;
        }

        $event->load('status');
        $statusDisplay = StatusService::getDisplayForStatus($event->status);
        $statusCode = $statusDisplay['code'] ?? '';

        $siteTitle = option('SiteTitle', 'IDSpeaker') ?: 'IDSpeaker';
        
        $waClosings = [
            'requested' => 'Terima kasih telah mempercayakan momen spesial Anda kepada kami 🙏 Reservasi Anda telah berhasil kami terima dan sedang dalam antrian proses. Tim kami akan segera menghubungi Anda untuk konfirmasi lebih lanjut.',
        
            'soon' => 'Terima kasih telah mempercayakan momen spesial Anda kepada kami 🙏 Reservasi Anda telah berhasil kami terima dan sedang dalam antrian proses. Tim kami akan segera menghubungi Anda untuk konfirmasi lebih lanjut.',
        
            'waiting_for_payment' => 'Reservasi Anda hampir selesai! 🎉 Untuk mengamankan jadwal pilihan Anda, mohon segera lakukan pembayaran sesuai quotation yang telah kami kirimkan. Jangan sampai tanggal impian Anda diambil orang lain ya! Butuh bantuan? Kami siap membantu Anda.',
        
            'paid' => 'Pembayaran Anda telah kami terima dengan baik ✅ Reservasi Anda kini resmi terkonfirmasi! Kami sangat antusias untuk mewujudkan momen tak terlupakan bersama Anda. Jika ada perubahan jadwal atau kebutuhan tambahan, jangan ragu untuk menghubungi kami.',
        
            'transfered' => 'Pembayaran Anda telah kami terima dengan baik ✅ Reservasi Anda kini resmi terkonfirmasi! Kami sangat antusias untuk mewujudkan momen tak terlupakan bersama Anda. Jika ada perubahan jadwal atau kebutuhan tambahan, jangan ragu untuk menghubungi kami.',
        
            'on_process' => 'Reservasi Anda sedang kami persiapkan dengan sepenuh hati 💼 Tim profesional kami bekerja keras untuk memastikan semua detail sempurna. Ada pertanyaan atau permintaan khusus? Kami selalu siap melayani Anda.',
        
            'on_progress' => 'Reservasi Anda sedang kami persiapkan dengan sepenuh hati 💼 Tim profesional kami bekerja keras untuk memastikan semua detail sempurna. Ada pertanyaan atau permintaan khusus? Kami selalu siap melayani Anda.',
        
            'completed' => 'Terima kasih telah mempercayakan momen berharga Anda kepada kami 🌟 Semoga acara berjalan dengan luar biasa dan meninggalkan kenangan indah! Kami akan sangat senang jika Anda bersedia berbagi kesan & ulasan. Sampai jumpa di momen spesial berikutnya!',
        
            'complate' => 'Terima kasih telah mempercayakan momen berharga Anda kepada kami 🌟 Semoga acara berjalan dengan luar biasa dan meninggalkan kenangan indah! Kami akan sangat senang jika Anda bersedia berbagi kesan & ulasan. Sampai jumpa di momen spesial berikutnya!',
        
            'cancelled' => 'Kami menerima pembatalan reservasi Anda dan memahami bahwa setiap situasi bisa berubah 🙏 Jika di lain waktu Anda membutuhkan layanan kami kembali, kami akan dengan senang hati membantu. Semoga dapat bekerja sama lagi di kesempatan mendatang!',
        ];

        $waClosing = $waClosings[$statusCode] ?? 'Apakah ada yang bisa kami bantu?';

        $waMessage = rawurlencode(
            'Halo ' . $user['name'] . ", \n\n" .
            'Terkait reservasi acara *' . $event->event_name . '* di ' . $siteTitle . ", \n\n" .
            $waClosing
        );
        $user['whatsapp_url'] = $phoneForWa !== '' ? 'https://wa.me/' . $phoneForWa . '?text=' . $waMessage : '';

        $paymentId = $event->payment_id ?? null;
        $paymentReceipt = null;
        $paymentProofUrl = null;
        if (!empty($paymentId)) {
            $paymentReceipt = PaymentReceipt::where('payment_id', $paymentId)
                ->orderByDesc('receipt_id')
                ->first();
            if ($paymentReceipt && !empty($paymentReceipt->img_path)) {
                $paymentProofUrl = asset('assets/images/payment-proof/' . $paymentReceipt->img_path);
            }
        }

        return view('Dashboard.Reservations.partials.detail-modal-content', [
            'reservation' => $data['reservation'],
            'user' => $user,
            'currentStatusCode' => $statusDisplay['code'],
            'currentStatusLabel' => $statusDisplay['label'],
            'currentStatusClass' => $statusDisplay['class'],
            'paymentId' => $paymentId,
            'paymentReceipt' => $paymentReceipt,
            'paymentProofUrl' => $paymentProofUrl,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        //To Get All Speakers
        $Reservation = Event::with('eventCategory')->with('status')->where('slug', '=', $slug)->firstOrFail();
        $eventCategories = EventCategory::all();
        $status = Status::all();
        return view('Dashboard.Reservations.edit',compact('Reservation','eventCategories','status'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $Title_en
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $slug)
    {
        $event = Event::where('slug', '=', $slug)->firstOrFail();
        $request->validate([
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_category_id' => 'required|exists:tbl_event_category,event_category_id',
            'status_id' => 'required|exists:tbl_status,status_id',
        ]);

        $event->event_name = $request->input('event_name');
        $event->description = $request->input('description');
        $event->event_category_id = $request->input('event_category_id');
        $event->status_id = $request->input('status_id');
        $event->save();

        ActivityLog::log('updated', 'reservation', $event->event_id, $event->event_name);

        return redirect()->route('Reservations.index')
            ->with('success', __('Reservation updated successfully.'));
    }

    /**
     * Approve reservation (set status to On Progress) and send approval email to requester.
     *
     * @param  int  $id  event_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function approve($id)
    {
        $event = Event::findOrFail($id);
        $statusId = (int) config('system.status.on_process');
        if (!$statusId) {
            $status = Status::whereIn('status_name', ['on_process', 'on_progress', 'On Progress'])->first();
            $statusId = $status ? (int) $status->status_id : 0;
        }
        if ($statusId) {
            $event->status_id = $statusId;
            $event->save();
            ActivityLog::log('updated', 'reservation', $event->event_id, $event->event_name . ' (approved)');

            $data = $this->getReservationAndUserData($event);
            $data['account_number'] = option('BankAccountNumber', '');
            $data['bank_name'] = option('BankName', 'BCA a/n Lifeguru');
            // Quotation: rincian per sesi (pembicara + harga) dan total
            $data['quotation'] = $this->buildQuotationFromReservation($data['reservation']);
            if (!empty($data['user']['email'])) {
                // Public payment confirmation link (tokenized, no login required)
                $payload = [
                    'event_id' => (int) $event->event_id,
                    'email' => (string) $data['user']['email'],
                    'exp' => now()->addDays(14)->timestamp,
                ];
                $token = Crypt::encryptString(json_encode($payload));
                $data['payment_confirm_url'] = url('/payment/confirm?token=' . urlencode($token));

                $pdfBytes = null;
                $pdfFilename = null;
                try {
                    $pdfFilename = 'Quotation-' . ($event->event_id ?? 'reservation') . '.pdf';
                    $quotationNumber = 'QT-' . now()->format('Y') . '-' . str_pad((string) ($event->event_id ?? 0), 4, '0', STR_PAD_LEFT);
                    $pdfBytes = Pdf::loadView('pdf.reservation-quotation', [
                        'reservation' => $data['reservation'],
                        'user' => $data['user'],
                        'quotation' => $data['quotation'],
                        'issued_at' => now(),
                        'valid_until' => now()->addDays(30),
                        'quotation_number' => $quotationNumber,
                        'site_title' => option('SiteTitle', 'IDSpeaker') ?: 'IDSpeaker',
                        'company_address' => option('Address', ''),
                        'company_phone' => option('PhoneNumber', ''),
                        'company_email' => option('Email', ''),
                        'company_website' => option('Website', ''),
                        'account_number' => $data['account_number'],
                        'bank_name' => $data['bank_name'],
                    ])->setPaper('A4', 'portrait')->output();
                } catch (\Throwable $e) {
                    Log::warning('Failed generating reservation quotation PDF', [
                        'event_id' => $event->event_id ?? null,
                        'exception' => get_class($e),
                        'error' => $e->getMessage(),
                    ]);
                }

                Mail::send('emails.reservation-approved', $data, function ($message) use ($data, $pdfBytes, $pdfFilename) {
                    $message->to($data['user']['email']);
                    $message->subject(__('Reservasi Anda telah disetujui') . ' — ' . (option('SiteTitle', 'IDSpeaker') ?: 'IDSpeaker'));
                    if (!empty($pdfBytes) && !empty($pdfFilename)) {
                        $message->attachData($pdfBytes, $pdfFilename, ['mime' => 'application/pdf']);
                    }
                });
            }
        }
        return response()->json(['success' => true, 'message' => __('Reservation approved.')]);
    }

    /**
     * Mark reservation as completed.
     *
     * @param  int  $id  event_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function complete($id)
    {
        $event = Event::findOrFail($id);
        $statusId = (int) config('system.status.completed');
        if (!$statusId) {
            $status = Status::whereIn('status_name', ['completed', 'Complate', 'Completed'])->first();
            $statusId = $status ? (int) $status->status_id : 0;
        }
        if ($statusId) {
            $previousStatusId = (int) ($event->status_id ?? 0);
            $event->status_id = $statusId;
            $event->save();
            ActivityLog::log('updated', 'reservation', $event->event_id, $event->event_name . ' (completed)');

            // Only send when status actually transitions to completed.
            if ($previousStatusId !== $statusId) {
                $data = $this->getReservationAndUserData($event);
                $siteTitle = option('SiteTitle', 'IDSpeaker') ?: 'IDSpeaker';
                $payload = array_merge($data, [
                    'site_title' => $siteTitle,
                    'user_name' => $data['user']['name'] ?? null,
                    'event_name' => $data['reservation']['event_name'] ?? null,
                    'event_category_name' => $data['reservation']['event_category_name'] ?? null,
                ]);

                $toEmail = (string) ($data['user']['email'] ?? '');
                if ($toEmail !== '') {
                    try {
                        Mail::send('emails.reservation-completed', $payload, function ($message) use ($toEmail, $siteTitle, $event) {
                            $message->to($toEmail);
                            $message->subject(__('Reservasi Selesai') . ' — ' . ($event->event_name ?? $siteTitle));
                        });
                    } catch (\Throwable $e) {
                        Log::warning('Failed sending reservation completed email', [
                            'event_id' => $event->event_id ?? null,
                            'email' => $toEmail,
                            'exception' => get_class($e),
                            'error' => $e->getMessage(),
                        ]);
                    }
                }

                // Also notify all speakers assigned to this reservation.
                // Collect unique speaker emails across all schedules.
                try {
                    $event->load([
                        'eventCategory',
                        'schedules',
                        'schedules.speakers',
                        'schedules.speakers.speaker',
                        'schedules.speakers.speaker.user',
                    ]);
                } catch (\Throwable $e) {
                    // If eager loading fails, skip speaker email but keep reservation completion successful.
                    Log::warning('Failed loading speaker relations for completed email', [
                        'event_id' => $event->event_id ?? null,
                        'exception' => get_class($e),
                        'error' => $e->getMessage(),
                    ]);
                }

                $speakerRecipients = [];
                if ($event->relationLoaded('schedules')) {
                    foreach ($event->schedules as $schedule) {
                        if (!$schedule || !$schedule->relationLoaded('speakers')) {
                            continue;
                        }
                        foreach ($schedule->speakers as $scheduleSpeaker) {
                            $speaker = $scheduleSpeaker ? $scheduleSpeaker->speaker : null;
                            if (!$speaker) {
                                continue;
                            }
                            $speakerEmail = trim((string) (($speaker->user->email ?? '') ?: ($speaker->email ?? '')));
                            if ($speakerEmail === '') {
                                continue;
                            }
                            $speakerName = (string) ($speaker->speaker_name ?? ($speaker->user->fullname ?? 'Pembicara'));
                            $speakerRecipients[$speakerEmail] = [
                                'email' => $speakerEmail,
                                'name' => $speakerName,
                            ];
                        }
                    }
                }

                foreach ($speakerRecipients as $recipient) {
                    try {
                        Mail::send('emails.reservation-completed-speaker', array_merge($payload, [
                            'speaker_name' => $recipient['name'] ?? 'Pembicara',
                            'speaker_email' => $recipient['email'] ?? null,
                        ]), function ($message) use ($recipient, $siteTitle, $event) {
                            $message->to($recipient['email']);
                            $message->subject(__('Acara Selesai') . ' — ' . ($event->event_name ?? $siteTitle));
                        });
                    } catch (\Throwable $e) {
                        Log::warning('Failed sending reservation completed email to speaker', [
                            'event_id' => $event->event_id ?? null,
                            'email' => $recipient['email'] ?? null,
                            'exception' => get_class($e),
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }
        }
        return response()->json(['success' => true, 'message' => __('Reservation completed.')]);
    }

    /**
     * Build reservation and user data from event (for modal detail and approval email).
     *
     * @param  \App\Models\Event  $event
     * @return array{reservation: array, user: array}
     */
    protected function getReservationAndUserData(Event $event): array
    {
        $event->load([
            'eventCategory',
            'schedules' => function ($q) {
                $q->orderBy('date')->orderBy('time_start');
            },
            'schedules.topic',
            'schedules.speakers' => function ($q) {
                $q->orderBy('priority');
            },
            'schedules.speakers.speaker.topics',
            'schedules.speakers.speaker.user',
        ]);

        $reservation = [
            'event_name' => $event->event_name,
            'event_category_name' => $event->eventCategory ? $event->eventCategory->event_category_name : '-',
            'description' => $event->description ?? '-',
            'price' => (int) $event->price,
            'schedules' => [],
        ];

        foreach ($event->schedules as $schedule) {
            $speakersArray = [];
            foreach ($schedule->speakers as $ss) {
                $sp = $ss->speaker;
                $expertise = $sp && $sp->relationLoaded('topics') && $sp->topics
                    ? $sp->topics->pluck('topic_name')->implode(', ')
                    : ($sp->profession ?? '-');
                $company = $sp && $sp->relationLoaded('user') && $sp->user
                    ? $sp->user->fullname
                    : ($sp->profession ?? 'Personal');
                if (empty($company) || $company === ($sp->speaker_name ?? '')) {
                    $company = 'Personal';
                }
                $speakersArray[] = [
                    'speaker_id' => $sp ? $sp->speaker_id : 0,
                    'name' => $sp ? $sp->speaker_name : '-',
                    'expertise' => $expertise,
                    'company' => $company,
                    'price' => (int) $ss->price,
                    'priority' => (int) $ss->priority,
                ];
            }
            $reservation['schedules'][] = [
                'session_name' => $schedule->session_name,
                'is_offline' => (int) $schedule->is_offline,
                'address' => $schedule->address ?? '',
                'date' => $schedule->date,
                'time_start' => Carbon::parse($schedule->time_start)->format('H:i'),
                'time_end' => Carbon::parse($schedule->time_end)->format('H:i'),
                'topic_name' => $schedule->topic ? $schedule->topic->topic_name : '-',
                'speakers' => $speakersArray,
            ];
        }

        $userName = '—';
        $userEmail = '';
        $userPhone = '';
        $uid = $event->user_reservation_id;
        if ($uid) {
            if (is_numeric($uid)) {
                $userModel = User::find($uid);
                $userName = $userModel ? $userModel->fullname : $uid;
                $userEmail = $userModel ? ($userModel->email ?? '') : '';
                $userPhone = $userModel ? ($userModel->phone_number ?? '') : '';
            } else {
                $guest = Guest::find($uid);
                $userName = $guest ? $guest->guest_name : $uid;
                $userEmail = $guest ? ($guest->email ?? '') : '';
                $userPhone = $guest ? ($guest->phone_number ?? '') : '';
            }
        }

        $user = [
            'name' => $userName,
            'email' => $userEmail,
            'phone_number' => $userPhone,
        ];

        return ['reservation' => $reservation, 'user' => $user];
    }

    /**
     * Bangun data quotation dari array reservation (per sesi: pembicara + harga, subtotal, total).
     *
     * @param  array  $reservation
     * @return array{items: array, total: int}
     */
    protected function buildQuotationFromReservation(array $reservation): array
    {
        $items = [];
        $grandTotal = 0;

        foreach (($reservation['schedules'] ?? []) as $index => $schedule) {
            $lines = [];
            $subtotal = 0;
            foreach (($schedule['speakers'] ?? []) as $speaker) {
                $price = (int) ($speaker['price'] ?? 0);
                $subtotal += $price;
                $lines[] = [
                    'speaker_name' => $speaker['name'] ?? '-',
                    'priority' => (int) ($speaker['priority'] ?? 1),
                    'price' => $price,
                ];
            }
            $grandTotal += $subtotal;
            $items[] = [
                'session_index' => $index + 1,
                'session_name' => $schedule['session_name'] ?? '-',
                'topic_name' => $schedule['topic_name'] ?? '-',
                'lines' => $lines,
                'subtotal' => $subtotal,
            ];
        }

        $total = (int) ($reservation['price'] ?? 0);
        if ($total <= 0 && $grandTotal > 0) {
            $total = $grandTotal;
        }

        return ['items' => $items, 'total' => $total];
    }

    /**
     * Reject reservation (set status to Cancelled).
     *
     * @param  int  $id  event_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function reject($id)
    {
        $event = Event::findOrFail($id);
        $statusId = (int) config('system.status.cancelled');
        if (!$statusId) {
            $status = Status::whereIn('status_name', ['cancelled', 'Cancelled'])->first();
            $statusId = $status ? (int) $status->status_id : 0;
        }
        if ($statusId) {
            $event->status_id = $statusId;
            $event->save();
            ActivityLog::log('updated', 'reservation', $event->event_id, $event->event_name . ' (rejected)');
        }
        return response()->json(['success' => true, 'message' => __('Reservation rejected.')]);
    }

    /**
     * Remove the specified resource trom storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Event::findOrFail($id);
        ActivityLog::log('deleted', 'reservation', $item->event_id, $item->event_name);
        $item->delete();
        return back()->with('Delete', 'Reservation deleted successfully');
    }
}
