<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fan;
use App\Models\FanHistory;
use Illuminate\Http\Request;

class FanDataController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code' => 'required|string',
            'temperature' => 'required|numeric',
            'is_on' => 'required|boolean',
            'speed' => 'nullable|integer|min:0|max:100',
        ]);

        // Cari kipas berdasarkan kode perangkat
        $fan = Fan::where(
            'device_code',
            $validated['device_code']
        )->first();

        if (!$fan) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat kipas tidak ditemukan.',
            ], 404);
        }

        // Perbarui data terbaru kipas
        $fan->update([
            'temperature' => $validated['temperature'],
            'is_on' => $validated['is_on'],
            'speed' => $validated['speed'] ?? $fan->speed,
        ]);

        // Simpan riwayat pembacaan suhu
        FanHistory::create([
            'fan_id' => $fan->id,
            'temperature' => $validated['temperature'],
            'is_on' => $validated['is_on'],
            'speed' => $validated['speed'] ?? $fan->speed,
            'note' => 'Data diterima dari ESP32',
            'recorded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kipas berhasil diterima.',
            'data' => $fan,
        ]);
    }
}
