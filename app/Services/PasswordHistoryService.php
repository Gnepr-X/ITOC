<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PasswordHistoryService
{
    /**
     * Modifier le mot de passe en empêchant sa réutilisation.
     */
    public function changePassword(User $user, string $newPassword): void
    {
        DB::transaction(function () use ($user, $newPassword) {

            // Verrouiller le compte pendant l'opération.
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Vérifier le mot de passe actuel.
            if (Hash::check($newPassword, $lockedUser->password)) {
                throw ValidationException::withMessages([
                    'password' => 'Vous ne pouvez pas réutiliser votre mot de passe actuel.',
                ]);
            }

            // Récupérer les cinq derniers anciens mots de passe.
            $histories = $lockedUser->passwordHistories()
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            // Vérifier qu'aucun ancien mot de passe n'est réutilisé.
            foreach ($histories as $history) {
                if (Hash::check($newPassword, $history->password)) {
                    throw ValidationException::withMessages([
                        'password' => 'Vous ne pouvez pas réutiliser l’un de vos cinq derniers mots de passe.',
                    ]);
                }
            }

            // Conserver le hash de l'ancien mot de passe.
            $lockedUser->passwordHistories()->create([
                'password' => $lockedUser->password,
            ]);

            // Enregistrer le nouveau mot de passe.
            $lockedUser->password = Hash::make($newPassword);
            $lockedUser->save();

            // Ne conserver que les cinq derniers anciens mots de passe.
            $idsToKeep = $lockedUser->passwordHistories()
                ->orderByDesc('id')
                ->limit(5)
                ->pluck('id');

            $lockedUser->passwordHistories()
                ->whereNotIn('id', $idsToKeep)
                ->delete();
        });
    }
}