<?php

namespace App\Http\Controllers;

use App\Models\Handout;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HandoutDownloadController extends Controller
{
    public function download(Request $request, Handout $handout): StreamedResponse|BinaryFileResponse|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $this->canAccess($user, $handout)) {
            abort(403, 'Você não tem permissão para acessar esta apostila.');
        }

        if ($handout->file_path && Storage::disk('public')->exists($handout->file_path)) {
            $filename = $handout->original_filename ?: basename($handout->file_path);

            return Storage::disk('public')->download($handout->file_path, $filename);
        }

        if ($handout->external_url) {
            return redirect()->away($handout->external_url);
        }

        return back()->with('error', 'Arquivo da apostila não encontrado no servidor.');
    }

    protected function canAccess(User $user, Handout $handout): bool
    {
        if ($user->isAdmin() || $user->isTeacher()) {
            return true;
        }

        if ($user->isStudent()) {
            return $user->enrollments()->where('course_id', $handout->course_id)->exists();
        }

        if ($user->isGuardian()) {
            $studentIds = $user->students()->pluck('users.id');

            return \App\Models\Enrollment::query()
                ->whereIn('student_id', $studentIds)
                ->where('course_id', $handout->course_id)
                ->exists();
        }

        return false;
    }
}
