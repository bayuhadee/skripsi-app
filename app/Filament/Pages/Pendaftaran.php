<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\InteractsWithUpp;
use App\Support\Alur;
use App\Models\Dosen;
use App\Models\Upp;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class Pendaftaran extends Page
{
    use InteractsWithUpp;

    protected static ?string $slug = 'pendaftaran';

    protected static ?string $navigationLabel = 'Data Pendaftaran';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?int $navigationSort = 2;

    public ?array $data = [];

    /** Mahasiswa yang sudah ada di tbproposal masuk alur Skripsi. */
    public static function canAccess(): bool
    {
        return Alur::upp();
    }

    public bool $baru = true;

    public function getTitle(): string
    {
        return $this->baru ? 'Formulir Pendaftaran UPP' : 'Update Data Pendaftaran';
    }

    public function mount(): void
    {
        $upp = $this->upp();
        $this->baru = $upp === null;

        if ($upp && ! $upp->bolehUbahData()) {
            Notification::make()->title('Data pendaftaran sudah tidak dapat diubah.')->warning()->send();
            $this->redirect(Dashboard::getUrl());

            return;
        }

        $mhs = $this->mahasiswa();

        $this->form->fill([
            'npm' => $this->pengguna()->NPM,
            'jurusan' => \App\Support\Jurusan::nama($this->pengguna()->NPM),
            'nama' => $mhs?->nama_lengkap,
            'telp' => $upp?->telp,
            'dosenPA' => $upp?->dosenPA,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('npm')->label('NPM')->disabled()->dehydrated(false),
                        TextInput::make('jurusan')->label('Jurusan')->disabled()->dehydrated(false),
                        TextInput::make('nama')
                            ->label('Nama Mahasiswa')
                            ->helperText('Apabila nama tidak sesuai, silakan minta perubahan data di TU.')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                        TextInput::make('telp')
                            ->label('Nomor HP (WA)')
                            ->placeholder('0812381212121')
                            ->tel()
                            ->required()
                            ->regex('/^(0|62|\+62)[0-9]{8,14}$/')
                            ->validationMessages(['regex' => 'Format nomor HP tidak valid, contoh 0812381212121.'])
                            ->maxLength(20),
                        Select::make('dosenPA')
                            ->label('Pembimbing Akademik')
                            ->placeholder('- pilih dosen -')
                            ->options(fn () => Dosen::query()
                                ->whereNotNull('Nama')->where('Nama', '!=', '')
                                ->orderBy('Nama')->pluck('Nama', 'Nama'))
                            ->searchable()
                            ->required(),
                    ]),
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
                        Action::make('simpan')->label('Simpan')->icon(Heroicon::OutlinedCheckCircle)->submit('simpan'),
                    ]),
                ]),
        ]);
    }

    public function simpan(): void
    {
        $data = $this->form->getState();
        $npm = $this->pengguna()->NPM;
        $upp = $this->upp();

        if ($upp && ! $upp->bolehUbahData()) {
            abort(403);
        }

        if ($upp === null) {
            Upp::create([
                'npm' => $npm,
                'telp' => $data['telp'],
                'dosenPA' => $data['dosenPA'],
                'tgl_daftar' => now()->toDateString(),
                'status_verifikasi' => null,
            ]);

            Notification::make()->title('Pendaftaran tersimpan. Silakan upload berkas UPP.')->success()->send();
            $this->redirect(Berkas::getUrl());

            return;
        }

        $upp->update(['telp' => $data['telp'], 'dosenPA' => $data['dosenPA']]);

        Notification::make()->title('Data pendaftaran diperbarui.')->success()->send();
        $this->redirect(Dashboard::getUrl());
    }
}
