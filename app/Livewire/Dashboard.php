<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $user;
    
    public $transactions;
    
    public $totalCredit;
    
    public $totalDebit;

    protected $listeners = ['transaction-saved' => 'loadData'];

    public function mount()
    {
        $this->loadData();
    }
    
    public function loadData()
    {
        $this->user = Auth::user()->fresh();

        $this->transactions = $this->user
            ->transactions()
            ->latest()
            ->take(10)
            ->get();

        $this->totalCredit = $this->user
            ->transactions()
            ->where('type', 'credit')
            ->sum('value');

        $this->totalDebit = $this->user
            ->transactions()
            ->where('type', 'debit')
            ->sum('value');
    }
    
    public function render()
    {
        return view('livewire.dashboard');
    }
}