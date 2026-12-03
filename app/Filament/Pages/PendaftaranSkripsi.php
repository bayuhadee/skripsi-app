<?php

namespace App\Filament\Pages;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Proposal;
use App\Models\Skripsi;
use App\Support\Alur;
use App\Support\Jurusan;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Formulir pendaftaran ujian skripsi (pengganti daftar.php lama).
 * Hanya untuk mahasiswa yang NPM-nya sudah ada di tbproposal.
 * Data proposal (idMhs, judul, tim pendamping) disalin ke tbskripsi.
 */
class PendaftaranSkripsi extends Page
{
    protected static ?string $slug = 'skripsi/pendaftaran';

    protected static ?string $title = 'Formulir Pendaftaran Ujian Skripsi';

    protected static ?string $navigationLabel = 'Pendaftaran Skripsi';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?int $navigationSort = 2;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Alur::skripsi();
    }

    /** Menu hanya tampil sebelum mendaftar; setelah itu pakai menu Ujian Skripsi. */
    public static function shouldRegisterNavigation(): bool
    {
        $npm = auth()->user()?->NPM;

        return filled($npm) && Skripsi::where('NPM', $npm)->doesntExist();
    }

    public function mount(): void
    {
        $npm = auth()->user()->NPM;

        if (Skripsi::where('NPM', $npm)->exists()) {
            $this->redirect(UjianSkripsi::getUrl());

            return;
        }

        $proposal = Proposal::milik($npm);

        $this->form->fill([
            'npm' => $npm,
            'jurusan' => Jurusan::nama($npm),
            'nama' => Skripsi::dariDb($proposal?->namaMhs) ?: Mahasiswa::where('NPM', $npm)->first()?->nama_lengkap,
            'judul' => Skripsi::dariDb($proposal?->judul),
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
                            ->required()
                            ->maxLength(100)
                            ->columnSpanFull(),
                        Select::make('dosenPA')
                            ->label('Pembimbing Akademik')
                            ->placeholder('- pilih dosen -')
                            ->options(fn () => Dosen::query()
                                ->whereNotNull('Nama')->where('Nama', '!=', '')
                                ->orderBy('Nama')->pluck('Nama', 'Nama'))
                            ->searchable()
                            ->required(),
                        TextInput::make('telp')
                            ->label('Nomor HP (WA)')
                            ->placeholder('0812381212121')
                            ->tel()
                            ->required()
                            ->regex('/^(0|62|\+62)[0-9]{8,14}$/')
                            ->validationMessages(['regex' => 'Format nomor HP tidak valid, contoh 0812381212121.'])
                            ->maxLength(20),
                        Textarea::make('judul')
                            ->label('Judul Skripsi')
                            ->rows(5)
                            ->required()
                            ->columnSpanFull(),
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
        $npm = auth()->user()->NPM;

        // Cegah pendaftaran ganda (mis. dua tab terbuka).
        if (Skripsi::where('NPM', $npm)->exists()) {
            $this->redirect(UjianSkripsi::getUrl());

            return;
        }

        $p = Proposal::milik($npm);
        $nama = trim($data['nama']);

        // Kolom sama dengan daftarproses.php lama.
        Skripsi::create([
            'idMhs' => (string) ($p?->idMhs ?? ''),
            'NPM' => $npm,
            'namaMhs' => $nama,
            'judul' => trim($data['judul']),
            'dosenPA' => $data['dosenPA'],
            'telp' => $data['telp'],
            'isAktif' => '1',
            'ismhs' => 1,
            'tanggalProposal' => now()->toDateString(),
            'tgldaftar' => now(),
            // Tim pendamping dari proposal; pendamping 4-5 diisi admin saat penjadwalan.
            'idPendamping1' => $p?->idPendamping1,
            'namaPendamping1' => $p?->namaPendamping1,
            'nipPendamping1' => $p?->nipPendamping1,
            'idPendamping2' => $p?->idPendamping2,
            'namaPendamping2' => $p?->namaPendamping2,
            'nipPendamping2' => $p?->nipPendamping2,
            'idPendamping3' => $p?->idPendamping3,
            'namaPendamping3' => $p?->namaPendamping3,
            // Kolom NOT NULL tanpa default.
            'fileTurnitin' => '',
        ]);

        Notification::make()->title('Pendaftaran tersimpan. Silakan lampirkan berkas persyaratan.')->success()->send();
        $this->redirect(UjianSkripsi::getUrl());
    }
}
