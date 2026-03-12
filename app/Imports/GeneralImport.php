<?php

namespace App\Imports;

use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GeneralImport implements ToModel, WithHeadingRow
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * @param array $row
     *
     * @return Model|null
     */
    public function model(array $row)
    {
        if (!isset($row['nama'])) {
            return null; // Stop import
        }

        $attributes = $this->model->getFillable();
        $data = [];

        foreach ($attributes as $attribute) {
            if (isset($row[$attribute])) {
                $data[$attribute] = $row[$attribute];
            }
        }

        $data['created_by'] = auth()->id();

        return new $this->model($data);
    }
}