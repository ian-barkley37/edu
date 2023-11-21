<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromptCategory extends Model
{
    use HasFactory;

    protected $table = 'prompts_categories';

    public function getListByIdCategory(int $id_category)
    {
        return $this->where('id_category', $id_category)->get();
    }

    public function getListByIdPrompt(int $id_prompt)
    {
        return $this->where('id_prompt', $id_prompt)->get();
    }

    public function addPromptCategory(?int $id_prompt, int $id_category)
    {
        return $this->insert(['id_prompt' => $id_prompt, 'id_category' => $id_category]);
    }

    public function deletePromptCategory(?int $id_prompt)
    {
        return $this->where('id_prompt', $id_prompt)->delete();
    }
}
