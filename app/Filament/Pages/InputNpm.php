<?php

namespace App\Filament\Pages;

use App\Models\Mahasiswa;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

/**
 * Login pertama: akun Google diikat ke NPM yang ada di tbmahasiswa.
 */
class InputNpm extends Page
{
    protected static ?string $slug = 'npm';

    protected static ?string $title = 'Masukkan NPM';

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        if (filled(auth()->user()->NPM)) {
            $this->redirect(Dashboard::getUrl());

            return;
        }

        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('npm')
                    ->label('NPM')
                    ->helperText('NPM hanya dapat diisi sekali dan akan terikat dengan akun Google Anda.')
                    ->required()
                    ->maxLength(12)
                    ->regex('/^[0-9]+$/')
                    ->validationMessages(['regex' => 'NPM hanya berisi angka.'])
                    ->autofocus(),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->livewireSubmitHandler('simpan')
                ->footer([
                    Actions::make([
                        Action::make('simpan')->label('Simpan NPM')->submit('simpan'),
                    ]),
                ]),
        ]);
    }

    public function simpan(): void
    {
        $npm = trim($this->form->getState()['npm']);

        if (! Mahasiswa::where('NPM', $npm)->exists()) {
            Notification::make()
                ->title('Login gagal')
                ->body('NPM tidak terdaftar di data mahasiswa. Silakan hubungi TU.')
                ->danger()
                ->send();

            throw ValidationException::withMessages(['data.npm' => 'NPM tidak ditemukan di data mahasiswa.']);
        }

        $user = auth()->user();

        $pemilik = User::where('NPM', $npm)->whereKeyNot($user->getKey())->first();

        if ($pemilik) {
            throw ValidationException::withMessages(['data.npm' => "NPM sudah digunakan oleh akun Google lain ({$pemilik->email}). "
                .'Silahkan login dengan email tersebut. '
                .'Apabila itu bukan email Anda, silahkan hubungi TU untuk mereset data.']);
        }

        $user->forceFill(['NPM' => $npm])->save();

        $this->redirect(Dashboard::getUrl());
    }
}
