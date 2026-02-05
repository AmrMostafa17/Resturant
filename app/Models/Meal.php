<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    //
    protected $fillable = ['name','description','price','image','category_id'];
    public function category(){
        return $this->belongsTo(Category::class);
    }
}
// $table->string('name');
// $table->text('description');
// $table->double('price');
// $table->text('image')->nullable();
// $table->foreignId('category_id')->constrained()->onDelete('cascade');
