<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DeliveryOrder extends Model
{
    public const STATUS_DRAFT = 'Draft';
    public const STATUS_SUBMITTED = 'Submitted';
    public const STATUS_UNDER_REVIEW = 'Under Review';
    public const STATUS_APPROVED = 'Approved';
    public const STATUS_REJECTED = 'Rejected';

    protected $table = 'deliveryorder';

    protected $primaryKey = 'DOID';

    public $timestamps = false;

    protected $fillable = [
        'supplierID',
        'PONumber',
        'userID',
        'DONumber',
        'DOLink',
        'proofLink',
        'status',
        'reason',
        'createdDate',
        'projectReference',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplierID', 'supplierID');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'DOID', 'DOID');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'PONumber', 'PONumber');
    }

    public function scopeForSupplier(Builder $query, int $supplierID): Builder
    {
        return $query->where('supplierID', $supplierID);
    }

    public function scopeEditableDraft(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(status) = ?', [strtolower(self::STATUS_DRAFT)]);
    }

    public static function dashboardForSupplier(int $supplierID): array
    {
        $query = self::with('supplier')->forSupplier($supplierID);

        return [
            'allDeliveryOrders' => (clone $query)
                ->orderByDesc('createdDate')
                ->get(),
            'submittedCount' => (clone $query)
                ->whereIn('status', [self::STATUS_SUBMITTED, self::STATUS_UNDER_REVIEW])
                ->count(),
            'approvedCount' => (clone $query)
                ->where('status', self::STATUS_APPROVED)
                ->count(),
            'rejectedCount' => (clone $query)
                ->where('status', self::STATUS_REJECTED)
                ->count(),
        ];
    }

    public static function findForSupplierOrFail(int $DOID, int $supplierID): self
    {
        return self::with('supplier')
            ->forSupplier($supplierID)
            ->where('DOID', $DOID)
            ->firstOrFail();
    }

    public static function findEditableDraftForSupplierOrFail(int $DOID, int $supplierID): self
    {
        return self::forSupplier($supplierID)
            ->editableDraft()
            ->where('DOID', $DOID)
            ->firstOrFail();
    }

    public static function submissionRules(
        int $supplierID,
        bool $isDraft,
        ?self $deliveryOrder = null
    ): array {
        $uniqueDONumber = Rule::unique('deliveryorder', 'DONumber');

        if ($deliveryOrder !== null) {
            $uniqueDONumber->ignore($deliveryOrder->DOID, 'DOID');
        }

        $doFileRequirement = $isDraft || ($deliveryOrder !== null && ! empty($deliveryOrder->DOLink))
            ? 'nullable'
            : 'required';

        $proofFileRequirement = $isDraft || ($deliveryOrder !== null && ! empty($deliveryOrder->proofLink))
            ? 'nullable'
            : 'required';

        return [
            'DONumber' => [
                'required',
                'string',
                'max:10',
                $uniqueDONumber,
            ],
            'PONumber' => [
                'required',
                'string',
                'max:80',
                Rule::exists('purchaseorder', 'PONumber')
                    ->where(fn ($query) => $query->where('supplierID', $supplierID)),
            ],
            'projectReference' => ['required', 'string', 'max:50'],
            'DO_file' => [
                $doFileRequirement,
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:4096',
            ],
            'Proof_file' => [
                $proofFileRequirement,
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:4096',
            ],
        ];
    }

    public static function createFromSubmission(
        array $validated,
        int $supplierID,
        ?string $doLink,
        ?string $proofLink,
        bool $isDraft
    ): self {
        return DB::transaction(function () use (
            $validated,
            $supplierID,
            $doLink,
            $proofLink,
            $isDraft
        ) {
            return self::create([
                'supplierID' => $supplierID,
                'PONumber' => $validated['PONumber'],
                'userID' => null,
                'DONumber' => $validated['DONumber'],
                'DOLink' => $doLink ?? '',
                'proofLink' => $proofLink,
                'status' => self::statusFromAction($isDraft),
                'reason' => null,
                'projectReference' => $validated['projectReference'],
                'createdDate' => now(),
            ]);
        });
    }

    public function updateFromSubmission(
        array $validated,
        ?string $doLink,
        ?string $proofLink,
        bool $isDraft
    ): self {
        return DB::transaction(function () use (
            $validated,
            $doLink,
            $proofLink,
            $isDraft
        ) {
            $this->update([
                'DONumber' => $validated['DONumber'],
                'PONumber' => $validated['PONumber'],
                'projectReference' => $validated['projectReference'],
                'DOLink' => $doLink ?? $this->DOLink,
                'proofLink' => $proofLink ?? $this->proofLink,
                'status' => self::statusFromAction($isDraft),
            ]);

            return $this;
        });
    }

    public static function statusFromAction(bool $isDraft): string
    {
        return $isDraft ? self::STATUS_DRAFT : self::STATUS_SUBMITTED;
    }
}
