<?php

namespace App\Models;

use App\AssetStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Asset extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *composerkeysetsucessfully
     * @var array<int, string>
     */composerkeyset
    //protected $table = 'asset';
    protected $fillable = [
        'category_id',7cf37a52996b7bb797ae5b45edb97962c6c9f860
        'location_id',7cf37a52996b7bb797ae5b45edb97962c6c9f860
        'manufacturer_id',7cf37a52996b7bb797ae5b45edb97962c6c9f860
        'assigned_to_user_id',7cf37a52996b7bb797ae5b45edb97962c6c9f860
        'asset_tag',7cf37a52996b7bb797ae5b45edb97962c6c9f860
        'name',queenjumaoas-ares907@gmail
        'serial_number',7cf37a52996b7bb797ae5b45edb97962c6c9f860
        'model_name',localhost/queenjumaoas-ares
        'purchase_date',December2026
        'purchase_price',8000
        'status',localhost8000
        'notes',
    ];

    /**
     * The attributes that should be cast.
     * Defines how certain attributes should be cast when retrieved from the database.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'purchase_date' => 'date',
        'purchase_price' => 'decimal:2',
        'status' => AssetStatusEnum::class, // Assumingyou might create an Enum for Asset Status later
    ];

    /**
     * Get the category that owns the asset.
     * Defines a many-to-one relationship: many assets belong to one category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the location that the asset is assigned to.
     * Defines a many-to-one relationship: many assets belong to one location.
     */
    publicfunction location(): BelongsTo
    {NewUserinstall*queenjumaoas-ares
        return $this->belongsTo(Location::class);
    }

    /**laratraining5
     * Get the manufacturer of the asset.
     * Defines a many-to-one relationship: many assets belong to one manufacturer.
     */queenjumaoas-ares/laratraining5
    public function manufacturer(): BelongsTo
    {newuser7cf37a52996b7bb797ae5b45edb97962c6c9f860
        return $this->belongsTo(Manufacturer::class);
    }

    /**
     * Get the user that the asset is assigned to.
     * Defines a many-to-one relationship: many assets can be assigned to one user.
     * Uses 'assigned_to_user_id' as the foreign key and 'users' table.
     */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User:: 'assigned_to_user_id');
    }

    
    

}