<?php

namespace App\Services\Customer;

use App\Enums\SubscriptionTypeEnum;
use App\Models\Booking;
use App\Models\Customer;
use App\Services\WorkingYear\WorkingYearContext;
use Illuminate\Support\Facades\DB;
use App\Models\Contract;
use RuntimeException;
use ZipArchive;

class CustomerService
{
    public function __construct(private readonly WorkingYearContext $workingYearContext)
    {}

    public function index(array $filters): array
    {
        $year = $this->workingYearContext->get();

        $query = Customer::query()
            ->withLatestContractStatus($year)
            ->search($filters['search'] ?? null)
            ->subscriptionType(
                $filters['subscription_type'] ?? null,
                $year
            )
            ->latestContractStatus(
                $filters['contract_status'] ?? null,
                $year
            );

        $totalCustomers = (clone $query)->count();

        $customers = $query
            ->with([
                'subscriptions' => fn ($query) => $query->where('year', $year),
            ])
            ->orderByDesc('id')
            ->paginate(24);

        return [
            'summary' => [
                'total_customers' => $totalCustomers,
            ],

            'customers' => $customers,
        ];
    }

    public function create(array $data)
    {
        $year = now()->year;

        return DB::transaction(function () use ($data, $year) {
            $customer = Customer::query()->create($data);

            $customer->subscriptions()->create([
                'year' => $year,
                'subscription_type' => SubscriptionTypeEnum::BRONZE->value,
            ]);

            return $customer->load([
                'subscriptions' => fn ($query) => $query->where('year', $year),
            ]);
        });
    }

    public function show(int $id)
    {
        $year = $this->workingYearContext->get();

        return Customer::query()
            ->withLatestContractStatus($year)
            ->with([
                'subscriptions' => fn ($query) => $query->where('year', $year),
            ])
            ->withCount([
                'bookings' => fn ($query) => $query->where('year', $year),
            ])
            ->findOrFail($id);
    }

    public function update(Customer $customer, array $data)
    {
        $customer->update($data);

        $year = now()->year;

        return Customer::query()
            ->withLatestContractStatus($year)
            ->with([
                'subscriptions' => fn ($query) => $query->where('year', $year),
            ])
            ->findOrFail($customer->id);
    }

    public function bookings(int $customerId, array $filters)
    {
        $year = $this->workingYearContext->get();

        Customer::query()->findOrFail($customerId);

        return Booking::query()
            ->where('customer_id', $customerId)
            ->where('year', $year)
            ->dateRange(
                $filters['from_date'] ?? null,
                $filters['to_date'] ?? null
            )
            ->with([
                'contract.media',
                'quotation',
                'flexBooking',
                'ledBooking',
                'externalBooking',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(24);
    }

    public function exportContracts(int $customerId, array $filters): ?array
{
    $year = $this->workingYearContext->get();

    Customer::query()->findOrFail($customerId);

    $contracts = Contract::query()
        ->whereHas('booking', function ($query) use ($customerId, $year) {
            $query->where('customer_id', $customerId)
                ->where('year', $year);
        })
        ->when(
            $filters['from_date'] ?? null,
            fn ($query, $date) => $query->whereDate('start_date', '>=', $date)
        )
        ->when(
            $filters['to_date'] ?? null,
            fn ($query, $date) => $query->whereDate('start_date', '<=', $date)
        )
        ->with('media')
        ->orderBy('id')
        ->get();

    if ($contracts->isEmpty()) {
        return null;
    }

    $zipPath = tempnam(sys_get_temp_dir(), 'customer-contracts-');

    if ($zipPath === false) {
        throw new RuntimeException('Failed to create temporary ZIP file.');
    }

    $zip = new ZipArchive();

    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        @unlink($zipPath);

        throw new RuntimeException('Failed to open ZIP archive.');
    }

    try {
        foreach ($contracts as $contract) {
            $folder = "contract-{$contract->id}";

            $zip->addEmptyDir($folder);
            $zip->addEmptyDir("{$folder}/contract_images");
            $zip->addEmptyDir("{$folder}/attachment_images");

            $this->addMediaCollectionToZip(
                $zip,
                $contract,
                'contract_images'
            );

            $this->addMediaCollectionToZip(
                $zip,
                $contract,
                'attachment_images'
            );
        }

        if (! $zip->close()) {
            throw new RuntimeException('Failed to finalize ZIP archive.');
        }
    } catch (\Throwable $exception) {
        $zip->close();
        @unlink($zipPath);
        throw $exception;
    }

    return [
        'path' => $zipPath,
        'filename' => "customer-{$customerId}-contracts-{$year}.zip",
    ];
}

    private function addMediaCollectionToZip(ZipArchive $zip,Contract $contract,string $collection): void
    {
        $mediaItems = $contract->getMedia($collection);
        foreach ($mediaItems as $index => $media) {
            $sourcePath = $media->getPath();

            if (! is_file($sourcePath)) {
                throw new RuntimeException(
                    "Media file not found: {$sourcePath}"
                );
            }

            $extension = pathinfo($media->file_name, PATHINFO_EXTENSION);

            if ($extension === '') {
                $extension = pathinfo($sourcePath, PATHINFO_EXTENSION);
            }

            $fileName = str_pad(
                (string) ($index + 1),
                2,
                '0',
                STR_PAD_LEFT
            );

            if ($extension !== '') {
                $fileName .= ".{$extension}";
            }

            $archivePath = "contract-{$contract->id}/{$collection}/{$fileName}";

            if (! $zip->addFile($sourcePath, $archivePath)) {
                throw new RuntimeException('Failed to add media file to ZIP.');
            }
        }
    }

}
