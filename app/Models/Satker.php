<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satker extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_satker',
        'id_pimpinan',
        'parent_id',
        'level',
    ];

    public function parent()
    {
        return $this->belongsTo(Satker::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Satker::class, 'parent_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'id_satker');
    }

    public function pimpinan()
    {
        return $this->belongsTo(User::class, 'id_pimpinan');
    }

    public function perkins()
    {
        return $this->belongsToMany(Perkin::class, 'perkin_satker', 'id_satker', 'id_perkin');
    }

    /**
     * Mendapatkan semua ID satker bawahan secara iteratif termasuk satker itu sendiri (aman dari siklus parent_id).
     */
    public function getDescendantIds()
    {
        $byParent = self::query()
            ->select(['id', 'parent_id'])
            ->get()
            ->groupBy('parent_id');

        $ids = [];
        $visited = [];
        $queue = [$this->id];

        while (!empty($queue)) {
            $currentId = array_shift($queue);
            if (isset($visited[$currentId])) {
                continue;
            }
            $visited[$currentId] = true;
            $ids[] = $currentId;

            foreach ($byParent->get($currentId, []) as $child) {
                if (!isset($visited[$child->id])) {
                    $queue[] = $child->id;
                }
            }
        }

        return $ids;
    }
}

