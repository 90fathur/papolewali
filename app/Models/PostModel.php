<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table            = 'posts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'title', 'slug', 'category', 'content', 'image', 'author_id', 'views', 'status', 'published_at'
    ];
    protected $useTimestamps    = true;

    public function getPublished(int $limit = 6, ?string $category = null)
    {
        $builder = $this->where('status', 'publish');
        if ($category) {
            $builder->where('category', $category);
        }
        return $builder->orderBy('published_at', 'DESC')->findAll($limit);
    }

    public function getBySlug(string $slug)
    {
        return $this->where('slug', $slug)->first();
    }
}
