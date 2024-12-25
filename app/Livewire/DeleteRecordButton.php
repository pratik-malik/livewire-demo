<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DeleteRecordButton extends Component
{
    public $model;
    public $recordId;

    public function mount($model, $recordId)
    {
        $this->model = $model;
        $this->recordId = $recordId;
    }

    public function deleteRecord()
    {
        if (empty($this->model)) {
            throw new \Exception('Model table not specified.');
        }

        $table = (new $this->model)->getTable();

        $deleted = DB::table($table)
            ->where('id', $this->recordId)
            ->delete();

        if ($deleted === 0) {
            throw new \Exception('Record not found or could not be deleted.');
        } else {
            $this->dispatch('record-deleted');
        }
    }

    public function render()
    {
        return view('livewire.delete-record-button');
    }
}
