<?php

// Определение пространства имен, к которому принадлежит класс.
namespace App\Models;

// Импорт необходимых классов из фреймворка Laravel.
use Illuminate\Database\Eloquent\Factories\HasFactory; // Трейт, который позволяет модели использовать фабрики для генерации экземпляров модели.
use Illuminate\Database\Eloquent\Model; // Базовый класс Model, от которого наследуются все Eloquent модели.
use Illuminate\Database\Eloquent\SoftDeletes; // Трейт, который позволяет использовать мягкое удаление для модели.

// Определение класса Post, который наследует класс Model.
class Post extends Model
{
    // Использование трейтов в классе.
    use HasFactory; // Добавление методов фабрики.
    use SoftDeletes; // Добавление функционала мягкого удаления.

    // Указание таблицы, с которой должна работать модель.
    protected $table = 'posts';

    // Определение защиты полей модели. Свойство $guarded = false означает, что нет защищенных полей,
    // и все атрибуты могут быть массово назначены.
    protected $guarded = false;

    // Метод tags, который определяет отношение "многие ко многим" между постами и тегами.
    public function tags()
    {
        // Возвращает объект отношения, указывая модель Tag и таблицу связей 'post_tags' с ключами для связи.
        return $this->belongsToMany(
            related:Tag::class, 
            table:'post_tags', 
            foreignPivotKey:'post_id', 
            relatedPivotKey: 'tag_id'
        );
    }

    // Метод category, который определяет отношение "один ко многим" между категориями и постами.
    public function category()
    {
        // Возвращает объект отношения, где Post принадлежит Category.
        return $this->belongsTo(Category::class, 'category_id');
    }

}
