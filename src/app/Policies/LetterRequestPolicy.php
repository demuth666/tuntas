<?php

namespace App\Policies;

use App\Enums\LetterStatus;
use App\Models\LetterRequest;
use App\Models\User;

class LetterRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isMahasiswa() || $user->isInstansi();
    }

    public function view(User $user, LetterRequest $letterRequest): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $letterRequest->user_id === $user->id;
        }

        if ($user->isInstansi()) {
            return $user->agency_id !== null
                && $letterRequest->agency_id === $user->agency_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isMahasiswa();
    }

    public function update(User $user, LetterRequest $letterRequest): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $letterRequest->user_id === $user->id
                && $letterRequest->status === LetterStatus::REVISION_NEEDED;
        }

        return false;
    }

    public function delete(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isAdmin();
    }

    public function verify(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isAdmin();
    }

    public function issue(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isAdmin();
    }

    public function send(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isAdmin();
    }

    public function archive(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isAdmin();
    }

    public function confirmReceipt(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isInstansi()
            && $user->agency_id !== null
            && $letterRequest->agency_id === $user->agency_id;
    }

    public function respond(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isInstansi()
            && $user->agency_id !== null
            && $letterRequest->agency_id === $user->agency_id;
    }
}
