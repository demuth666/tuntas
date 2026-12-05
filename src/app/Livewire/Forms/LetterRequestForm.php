<?php

namespace App\Livewire\Forms;

use App\Models\LetterRequest;
use App\Models\User;
use Livewire\Form;

class LetterRequestForm extends Form
{
    public ?int $letter_type_id = null;

    public string $course_or_activity = '';

    public string $planned_date = '';

    public string $purpose = '';

    public string $phone = '';

    public string $agency_mode = 'registered';

    public ?int $agency_id = null;

    public string $custom_agency_name = '';

    public string $custom_agency_address = '';

    /** @var array<int, array{name: string, nim: string}> */
    public array $group_members = [];

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'letter_type_id' => ['required', 'integer', 'exists:letter_types,id'],
            'course_or_activity' => ['required', 'string', 'min:3', 'max:255'],
            'planned_date' => ['required', 'date'],
            'purpose' => ['required', 'string', 'min:10', 'max:2000'],
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'agency_mode' => ['required', 'in:registered,manual'],
            'agency_id' => ['nullable', 'required_if:agency_mode,registered', 'integer', 'exists:agencies,id'],
            'custom_agency_name' => ['nullable', 'required_if:agency_mode,manual', 'string', 'max:255'],
            'custom_agency_address' => ['nullable', 'required_if:agency_mode,manual', 'string', 'max:500'],
            'group_members' => ['array', 'max:20'],
            'group_members.*.name' => ['required', 'string', 'max:150'],
            'group_members.*.nim' => ['required', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'letter_type_id' => 'jenis surat',
            'course_or_activity' => 'mata kuliah atau nama kegiatan',
            'planned_date' => 'rencana tanggal kegiatan',
            'purpose' => 'tujuan pengajuan',
            'phone' => 'nomor kontak WA/HP',
            'agency_mode' => 'mode instansi tujuan',
            'agency_id' => 'instansi tujuan',
            'custom_agency_name' => 'nama instansi tujuan',
            'custom_agency_address' => 'alamat instansi tujuan',
            'group_members.*.name' => 'nama anggota kelompok',
            'group_members.*.nim' => 'NIM anggota kelompok',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'letter_type_id.required' => 'Pilih jenis surat yang akan diajukan.',
            'course_or_activity.required' => 'Mata kuliah atau nama kegiatan wajib diisi.',
            'planned_date.required' => 'Rencana tanggal kegiatan wajib diisi.',
            'purpose.required' => 'Tujuan pengajuan wajib diisi.',
            'purpose.min' => 'Tujuan pengajuan minimal :min karakter agar mudah diverifikasi.',
            'phone.required' => 'Nomor kontak WA/HP aktif wajib diisi.',
            'agency_id.required_if' => 'Pilih salah satu instansi tujuan yang terdaftar.',
            'custom_agency_name.required_if' => 'Nama instansi tujuan wajib diisi.',
            'custom_agency_address.required_if' => 'Alamat instansi tujuan wajib diisi.',
            'group_members.*.name.required' => 'Nama anggota kelompok wajib diisi.',
            'group_members.*.nim.required' => 'NIM anggota kelompok wajib diisi.',
        ];
    }

    public function fillFromUser(User $user): void
    {
        $this->phone = (string) ($user->phone ?? '');
    }

    public function fillFromLetterRequest(LetterRequest $letterRequest): void
    {
        $this->letter_type_id = $letterRequest->letter_type_id;
        $this->course_or_activity = $letterRequest->course_or_activity;
        $this->planned_date = $letterRequest->planned_date?->format('Y-m-d') ?? '';
        $this->purpose = $letterRequest->purpose;
        $this->phone = (string) ($letterRequest->user?->phone ?? '');

        if ($letterRequest->agency_id) {
            $this->agency_mode = 'registered';
            $this->agency_id = $letterRequest->agency_id;
            $this->custom_agency_name = '';
            $this->custom_agency_address = '';
        } else {
            $this->agency_mode = 'manual';
            $this->agency_id = null;
            $this->custom_agency_name = (string) ($letterRequest->custom_agency_name ?? '');
            $this->custom_agency_address = (string) ($letterRequest->custom_agency_address ?? '');
        }

        $this->group_members = collect($letterRequest->group_members ?? [])
            ->map(fn ($member): array => [
                'name' => (string) ($member['name'] ?? ''),
                'nim' => (string) ($member['nim'] ?? ''),
            ])
            ->values()
            ->all();
    }

    public function addGroupMember(): void
    {
        if (count($this->group_members) >= 20) {
            return;
        }

        $this->group_members[] = ['name' => '', 'nim' => ''];
    }

    public function removeGroupMember(int $index): void
    {
        if (! array_key_exists($index, $this->group_members)) {
            return;
        }

        unset($this->group_members[$index]);
        $this->group_members = array_values($this->group_members);
    }

    public function switchAgencyMode(string $mode): void
    {
        if (! in_array($mode, ['registered', 'manual'], true)) {
            return;
        }

        $this->agency_mode = $mode;

        if ($mode === 'registered') {
            $this->custom_agency_name = '';
            $this->custom_agency_address = '';
        } else {
            $this->agency_id = null;
        }

        $this->resetValidation(['agency_id', 'custom_agency_name', 'custom_agency_address']);
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'letter_type_id' => $this->letter_type_id,
            'agency_id' => $this->agency_mode === 'registered' ? $this->agency_id : null,
            'custom_agency_name' => $this->agency_mode === 'manual' ? $this->custom_agency_name : null,
            'custom_agency_address' => $this->agency_mode === 'manual' ? $this->custom_agency_address : null,
            'course_or_activity' => $this->course_or_activity,
            'group_members' => $this->group_members,
            'purpose' => $this->purpose,
            'planned_date' => $this->planned_date,
        ];
    }
}
