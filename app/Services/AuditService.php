<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditService
{
    public function log(
        string $action,
        string $module,
        string $description,
        array $context = [],
        ?Request $request = null
    ): void {
        $request = $request ?? request();
        $user = Auth::user();

        $payload = [
            'action'      => strtoupper($action), // CREATE, UPDATE, DELETE, READ, DOWNLOAD
            'module'      => $module,
            'description' => $description,
            'user_id'     => $user?->id,
            'user_email'  => $user?->email,
            'ip'          => $request?->ip(),
            'user_agent'  => $request?->userAgent(),
            'context'     => $context,
            'timestamp'   => now()->toIso8601String(),
        ];

        Log::channel('stack')->info('AUDIT_EVENT', $payload);
    }

    public function logRead(string $module, string $description, array $context = [], ?Request $request = null): void
    {
        $this->log('READ', $module, $description, $context, $request);
    }

    public function logDownload(string $module, string $description, array $context = [], ?Request $request = null): void
    {
        $this->log('DOWNLOAD', $module, $description, $context, $request);
    }
}
