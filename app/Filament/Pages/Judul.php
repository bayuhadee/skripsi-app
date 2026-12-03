<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\InteractsWithUpp;
use App\Support\Alur;
use App\Models\Upp;
use App\Rules\LinkGoogleDrive;
use App\Support\DriveLink;
use App\Support\GooglePicker;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class Judul extends Page
{
    use InteractsWithUpp;

    protected static ?string $slug = 'judul';

    protected static ?string $title = 'Judul & Proposal';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?int $navigationSort = 4;

    public ?array $data = [];

    /** Mahasiswa yang sudah ada di tbproposal masuk alur Skripsi. */
    public static function canAccess(): bool
    {
        return Alur::upp();
    }

    public static function shouldRegisterNavigation(): bool
    {
        $npm = auth()->user()?->NPM;

        return (bool) Upp::where('npm', $npm)->first()?->bolehIsiJudul();
    }

    public function mount(): void
    {
        $upp = $this->upp();

        if (! $upp?->bolehIsiJudul()) {
            $this->redirect(Dashboard::getUrl());

            return;
        }

        $this->form->fill([
            'judul' => $upp->judul,
            'fileproposal' => DriveLink::isLink($upp->fileproposal) ? $upp->fileproposal : null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $info = config('upp.proposal');

        return $schema
            ->components([
                Section::make()->schema([
                    Textarea::make('judul')
                        ->label('Judul Proposal')
                        ->rows(3)
                        ->required()
                        ->maxLength(1000),
                    GooglePicker::pasang(TextInput::make('fileproposal')
                        ->label($info['label'].' (link file PDF di Google Drive)')
                        ->placeholder('https://drive.google.com/file/d/.../view')
                        ->helperText(GooglePicker::aktif()
                            ? 'Klik kolom untuk memilih atau mengupload file dari Google Drive.'
                            : 'Pastikan akses file "Siapa saja yang memiliki link".')
                        ->prefixIcon(Heroicon::OutlinedLink)
                        ->url()
                        ->maxLength(100)
                        ->rule(new LinkGoogleDrive)
                        ->required(), 'data.fileproposal', true),
                ]),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        $upp = $this->upp();
        $ditolak = $upp?->tahap() === Upp::JUDUL_DITOLAK;

        return $schema->components([
            Callout::make($ditolak ? 'Judul belum disetujui' : 'Berkas telah disetujui')
                ->description($ditolak
                    ? 'Keterangan: '.($upp->ket_kejur ?: '-').'. Silakan perbaiki judul dan lampirkan kembali link file proposal.'
                    : 'Berkas yang Anda lampirkan telah disetujui oleh Koordinator Skripsi. Silakan masukkan judul serta link file UPP.')
                ->status($ditolak ? 'danger' : 'success'),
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
        $upp = $this->upp();
        abort_unless($upp?->bolehIsiJudul(), 403);

        $data = $this->form->getState();

        $upp->update([
            'judul' => trim($data['judul']),
            'fileproposal' => DriveLink::normalisasi($data['fileproposal']),
            'status_verifikasi' => '1',
        ]);

        Notification::make()->title('Usulan proposal penelitian terkirim untuk diverifikasi.')->success()->send();
        $this->redirect(Dashboard::getUrl());
    }
}
