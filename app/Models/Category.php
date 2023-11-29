<?php
namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\PromptCategory;
use DB; // Use the DB facade for raw queries

class Category extends Model
{
    use CrudTrait;
    use HasFactory;

    protected $table = 'categories'; // Explicitly defining the table name is optional if it follows Laravel's naming convention

    public function getList($order = 'item_order', $limit = 999999)
    {
        // Using Eloquent to get the list, ordered and limited
        return $this->orderBy($order)->limit($limit)->get();
    }

    public function getListFront()
    {
        // Using Eloquent's relationship and aggregate functions
        return $this->withCount(['promptsCategories as amount_prompt'])
            ->where('status', '1')
            ->orderBy('item_order')
            ->get();
    }

    public function getMaxOrder()
    {
        // Using Eloquent to get the max order
        return $this->max('item_order');
    }

    public function getListFrontLimit($limit)
    {
        // Combining methods to add a limit
        return $this->getListFront()->take($limit);
    }

    public function getBySlug($slug)
    {
        // Using Eloquent to get a category by slug
        return $this->where('slug', $slug)->first();
    }

    // Define the relationship with PromptsCategories (assuming you have a PromptsCategory model)
    public function promptsCategories()
    {
        return $this->hasMany(PromptCategory::class, 'id_category');
    }
}
