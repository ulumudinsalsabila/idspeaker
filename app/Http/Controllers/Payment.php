<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\PDF;
use Carbon\Carbon;
use Illuminate\Database\QueryException;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Payment as ModelsPayment;
use App\Models\PaymentReceipt;
use App\Models\Quotation;
use App\Models\ViewEvents;
use App\User;

class Payment extends Controller {
    /**
     * Public transfer confirmation page (from approval email).
     * Token payload: {event_id:int, email?:string, exp:int}
     */
    public function confirmTransfer(Request $request)
    {
        $token = (string) $request->query('token', '');
        if ($token === '') {
            abort(403, 'Token tidak valid.');
        }

        try {
            $payload = json_decode(Crypt::decryptString($token), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            abort(403, 'Token tidak valid.');
        }

        $eventId = (int) ($payload['event_id'] ?? 0);
        $exp = (int) ($payload['exp'] ?? 0);
        if ($eventId <= 0 || ($exp > 0 && time() > $exp)) {
            abort(403, 'Token sudah kedaluwarsa atau tidak valid.');
        }

        $event = Event::find($eventId);
        if (!$event) {
            abort(404, 'Event tidak ditemukan.');
        }

        $uploadedFileUrl = null;
        if ($event->payment_id) {
            $receipt = PaymentReceipt::where('payment_id', $event->payment_id)->first();
            $uploadedFileUrl = $receipt ? $receipt->img_path : null;
        }

        $deadlineDays = (int) config('system.status.payment_deadline');
        $deadlineAt = $event->created_at ? Carbon::parse($event->created_at)->addDays(max($deadlineDays, 0)) : null;

        return view('Pages.Payment.confirm-transfer', [
            'token' => $token,
            'event' => $event,
            'uploadedFileUrl' => $uploadedFileUrl,
            'deadlineAt' => $deadlineAt,
        ]);
    }

    /**
     * Public upload transfer proof (from approval email).
     */
    public function uploadTransferProof(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'paymentProof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $payload = json_decode(Crypt::decryptString($request->token), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            return back()->with('error', 'Token tidak valid.');
        }

        $eventId = (int) ($payload['event_id'] ?? 0);
        $exp = (int) ($payload['exp'] ?? 0);
        if ($eventId <= 0 || ($exp > 0 && time() > $exp)) {
            return back()->with('error', 'Token sudah kedaluwarsa atau tidak valid.');
        }

        $fileName = null;
        $uploadDir = public_path('assets/images/payment-proof');

        DB::beginTransaction();
        try {
            $paymentId = $this->generatePayment($eventId, 'transfer');

            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $receipt = PaymentReceipt::where('payment_id', $paymentId)->first();
            if ($receipt && File::exists(public_path('assets/images/payment-proof/' . $receipt->img_path))) {
                File::delete(public_path('assets/images/payment-proof/' . $receipt->img_path));
            }

            $fileName = Str::random(10) . '_proof.' . $request->file('paymentProof')->extension();
            $request->file('paymentProof')->move($uploadDir, $fileName);

            if ($receipt) {
                $receipt->update(['img_path' => $fileName]);
            } else {
                try {
                    PaymentReceipt::create([
                        'payment_id' => $paymentId,
                        'img_path' => $fileName,
                    ]);
                } catch (QueryException $e) {
                    $msg = $e->getMessage();
                    if (str_contains($msg, "Field 'receipt_id'") && str_contains($msg, "doesn't have a default value")) {
                        $maxId = (int) DB::table('tbl_receipt_payment')->max('receipt_id');
                        $newId = $maxId + 1;
                        DB::table('tbl_receipt_payment')->insert([
                            'receipt_id' => $newId,
                            'payment_id' => $paymentId,
                            'img_path' => $fileName,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        throw $e;
                    }
                }
            }

            DB::commit();
            return redirect()->route('payment.confirm', ['token' => $request->token])
                ->with('success', 'Bukti pembayaran berhasil diunggah. Tim kami akan melakukan verifikasi.');
        } catch (\Throwable $e) {
            DB::rollBack();
            if (!empty($fileName) && File::exists($uploadDir . '/' . $fileName)) {
                File::delete($uploadDir . '/' . $fileName);
            }
            Log::error('Public upload payment failed', [
                'event_id' => $eventId ?? null,
                'exception' => get_class($e),
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Gagal mengunggah bukti pembayaran. Silakan coba lagi.');
        }
    }

    /**
     * Public quotation PDF (from approval email / payment confirm page).
     * Token payload: {event_id:int, email?:string, exp:int}
     */
    public function confirmQuotationPdf(Request $request)
    {
        $token = (string) $request->query('token', '');
        if ($token === '') {
            abort(403, 'Token tidak valid.');
        }

        try {
            $payload = json_decode(Crypt::decryptString($token), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            abort(403, 'Token tidak valid.');
        }

        $eventId = (int) ($payload['event_id'] ?? 0);
        $exp = (int) ($payload['exp'] ?? 0);
        if ($eventId <= 0 || ($exp > 0 && time() > $exp)) {
            abort(403, 'Token sudah kedaluwarsa atau tidak valid.');
        }

        $event = Event::find($eventId);
        if (!$event) {
            abort(404, 'Event tidak ditemukan.');
        }

        $data = $this->buildReservationAndUserDataForPdf($event);
        $quotation = $this->buildQuotationFromReservationForPdf($data['reservation']);

        $quotationNumber = 'QT-' . now()->format('Y') . '-' . str_pad((string) ($event->event_id ?? 0), 4, '0', STR_PAD_LEFT);
        $filename = 'Quotation-' . ($event->event_id ?? 'reservation') . '.pdf';

        $pdf = PDF::loadView('pdf.reservation-quotation', [
            'reservation' => $data['reservation'],
            'user' => $data['user'],
            'quotation' => $quotation,
            'issued_at' => now(),
            'valid_until' => now()->addDays(30),
            'quotation_number' => $quotationNumber,
            'site_title' => option('SiteTitle', 'IDSpeaker') ?: 'IDSpeaker',
            'company_address' => option('Address', ''),
            'company_phone' => option('PhoneNumber', ''),
            'company_email' => option('Email', ''),
            'company_website' => option('Website', ''),
            'account_number' => option('BankAccountNumber', ''),
            'bank_name' => option('BankName', 'BCA a/n Lifeguru'),
        ])->setPaper('A4', 'portrait');

        // Stream inline so browser can print/save.
        return $pdf->stream($filename);
    }

    protected function buildReservationAndUserDataForPdf(Event $event): array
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
                'time_start' => $schedule->time_start ? Carbon::parse($schedule->time_start)->format('H:i') : '',
                'time_end' => $schedule->time_end ? Carbon::parse($schedule->time_end)->format('H:i') : '',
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

    protected function buildQuotationFromReservationForPdf(array $reservation): array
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

    public function transferMethod($eventId) {
        // Dekripsi event ID
        $eventId = Crypt::decrypt($eventId);
        $event = Event::find($eventId);
    
        if (!$event) {
            abort(404, 'Event tidak ditemukan.');
        }
    
        // Dapatkan URL file yang sudah diunggah sebelumnya (jika ada)
        $uploadedFileUrl = null;
        if ($event->payment_id) {
            $receipt = PaymentReceipt::where('payment_id', $event->payment_id)->first();
            $uploadedFileUrl = $receipt ? $receipt->img_path : null;
        }
    
        return view('Pages.Payment.transfer', compact('eventId', 'event', 'uploadedFileUrl'));
    }

    public function uploadPayment(Request $request) {
        // Validasi file yang diunggah
        $request->validate([
            'paymentProof' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);
    
        DB::beginTransaction();
    
        try {
            $eventId = $request->eventId;
            $paymentId = $this->generatePayment($eventId, 'transfer');
    
            // Tangani file bukti pembayaran
            if ($request->hasFile('paymentProof')) {
                $uploadDir = public_path('assets/images/payment-proof');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }

                $receipt = PaymentReceipt::where('payment_id', $paymentId)->first();
    
                // Hapus file bukti bayar sebelumnya jika ada
                if ($receipt && File::exists(public_path('assets/images/payment-proof/' . $receipt->img_path))) {
                    File::delete(public_path('assets/images/payment-proof/' . $receipt->img_path));
                }
    
                // Generate nama file baru
                $fileName = Str::random(10) . '_proof.' . $request->paymentProof->extension();
    
                // Simpan file baru ke direktori
                $request->paymentProof->move($uploadDir, $fileName);
    
                if ($receipt) {
                    // Update data bukti pembayaran jika sudah ada
                    $receipt->update(['img_path' => $fileName]);
                } else {
                    // Buat data baru jika belum ada
                    PaymentReceipt::create([
                        'payment_id' => $paymentId,
                        'img_path' => $fileName,
                    ]);
                }
            }

            DB::commit(); 
    
            return redirect()->route('user.reservation-detail', ['eventId' => Crypt::encrypt($eventId)])
                ->with('success', 'Bukti pembayaran berhasil diunggah!');
        } catch (\Exception $e) {
            DB::rollback(); 
            Log::error('Upload payment failed: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengunggah bukti pembayaran. Silakan coba lagi.');
        }
    }

    public function generatePayment($eventId, $method) {
        $event = Event::findOrFail($eventId); // Pastikan event ada

        // Periksa apakah pembayaran sudah ada
        // Jangan pakai findOrFail: beberapa environment punya data legacy (event.payment_id ada, tapi record payment tidak ada).
        $payment = $event->payment_id ? ModelsPayment::find($event->payment_id) : null;
        if (!$payment) {
            try {
                $payment = ModelsPayment::create([
                    'payment_method' => $method
                ]);
            } catch (QueryException $e) {
                // Some environments have non-AUTO_INCREMENT payment_id (legacy schema).
                // Fallback: insert with explicit payment_id.
                $msg = $e->getMessage();
                if (str_contains($msg, "Field 'payment_id'") && str_contains($msg, "doesn't have a default value")) {
                    $maxId = (int) DB::table('tbl_payment')->max('payment_id');
                    $newId = $maxId + 1;
                    DB::table('tbl_payment')->insert([
                        'payment_id' => $newId,
                        'payment_method' => $method,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $payment = ModelsPayment::find($newId);
                    if (!$payment) {
                        // As a last resort, return the new id for downstream usage.
                        $payment = new ModelsPayment(['payment_method' => $method]);
                        $payment->payment_id = $newId;
                    }
                } else {
                    throw $e;
                }
            }
            $event->payment_id = $payment->payment_id;
            $event->save();
        }

        // Update status hanya untuk alur transfer proof.
        // Generate quotation tidak berarti user sudah transfer.
        if ($method === 'transfer') {
            $event->status_id = config('system.status.transfered'); // Update status menjadi 'Sudah Transfer'
            $event->save();
        }

        return $payment->payment_id;
    }

    public function quotationMethod($eventId) {
        $encryptedEventId = $eventId;
        $eventId = Crypt::decrypt($eventId);
        $event = Event::find($eventId);
    
        if (!$event) {
            abort(404, 'Event tidak ditemukan.');
        }

        return view('Pages.Payment.quotation', compact('eventId', 'encryptedEventId', 'event'));
    }

    public function generateQuotation(Request $request) {
        // Validasi input
        $validated = $request->validate([
            'event_id' => 'required',
            'client_name' => 'required|string|max:255',
            'client_address' => 'required',
        ]);

        DB::beginTransaction();

        try {
            $eventId = $validated['event_id'];
            $paymentId = $this->generatePayment($eventId, 'quotation');

            $events = ViewEvents::where('event_id', $eventId)->get(); 

            $data = [
                'client_name' => $validated['client_name'],
                'client_address' => $validated['client_address'],
                'events' => $events,
                'date' => now()->format('l, d F Y'), // Tanggal generate PDF
            ];

            Quotation::create([
                'payment_id' => $paymentId,
                'company_name' => $data['client_name'],
                'company_address' => $data['client_address']
            ]);

            DB::commit();

            // Generate PDF menggunakan view
            $pdf = PDF::loadView('Pages.Payment.quotation-pdf', $data);
            return $pdf->download('Quotation.pdf');
        } catch (\Exception $e) {
            DB::rollback(); // Rollback transaksi jika terjadi kesalahan

            // Log error untuk debugging
            Log::error('Generate quotation failed: ' . $e->getMessage());

            return back()->with('error', 'Gagal generate quotation. Silakan coba lagi.');
        }
    }

    public function downloadQuotation($eventId) {
        $event = Event::find($eventId);
        if (!$event) {
            abort(404, 'Event tidak ditemukan.');
        }
        $events = ViewEvents::where('event_id', $eventId)->get(); 
        $quotation = $event->payment_id ? Quotation::where('payment_id', $event->payment_id)->first() : null;
        if (!$quotation) {
            abort(404, 'Quotation tidak ditemukan.');
        }
        
        $data = [
            'client_name' => $quotation['company_name'],
            'client_address' => $quotation['company_address'],
            'events' => $events,
            'date' => $quotation->created_at,
        ];

        $pdf = PDF::loadView('Pages.Payment.quotation-pdf', $data);
        return $pdf->download('Quotation.pdf');
    }
}
