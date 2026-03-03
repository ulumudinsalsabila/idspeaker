<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\PDF;

use App\Models\Event;
use App\Models\Payment as ModelsPayment;
use App\Models\PaymentReceipt;
use App\Models\Quotation;
use App\Models\ViewEvents;

class Payment extends Controller {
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
                $receipt = PaymentReceipt::where('payment_id', $paymentId)->first();
    
                // Hapus file bukti bayar sebelumnya jika ada
                if ($receipt && File::exists(public_path('assets/images/payment-proof/' . $receipt->img_path))) {
                    File::delete(public_path('assets/images/payment-proof/' . $receipt->img_path));
                }
    
                // Generate nama file baru
                $fileName = Str::random(10) . '_proof.' . $request->paymentProof->extension();
    
                // Simpan file baru ke direktori
                $request->paymentProof->move(public_path('assets/images/payment-proof'), $fileName);
    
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
        $payment = $event->payment_id ? ModelsPayment::findOrFail($event->payment_id) : null;
        if (!$payment) {
            $payment = ModelsPayment::create([
                'payment_method' => $method
            ]);
            $event->payment_id = $payment->payment_id;
            $event->save();
        }

        $event->status_id = config('system.status.transfered'); // Update status menjadi 'Sudah Transfer'
        $event->save();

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
        $events = ViewEvents::where('event_id', $eventId)->get(); 
        $quotation = Quotation::where('payment_id', $event->payment_id)->first();
        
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
