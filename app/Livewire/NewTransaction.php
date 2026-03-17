<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NewTransaction extends Component
{
    public $description = '';
    
    public $type = 'credit';
    
    public $value = '';

    protected $rules = [
        'description' => 'required|min:3',
        'type' => 'required|in:credit,debit',
        'value' => 'required|numeric|min:0.01',
    ];

    public function save()
    {
        $this->value = preg_replace('/[^0-9.]/', '', $this->value);

        $this->validate();

        $user = Auth::user();

        $user->transactions()->create([
            'description' => $this->description,
            'type' => $this->type,
            'value' => $this->value,
        ]);

        $credits = $user->transactions()->where('type','credit')->sum('value');
        $debits  = $user->transactions()->where('type','debit')->sum('value');

        $user->update(['balance' => $credits - $debits]);

        $this->reset(['description','value']);
        $this->type = 'credit';

        $this->dispatch('transaction-saved');
    }

    public function render()
    {
        return view('livewire.new-transaction');
    }
}