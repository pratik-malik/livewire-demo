<?php

namespace App\Livewire;

use App\Models\Cart as ModelsCart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;

class Checkout extends Component
{
    public $cart;
    public $name;
    public $email;
    public $subtotal;
    public $storePickup = 99;
    public $tax;
    public $total;
    public $clientSecret;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->cart = ModelsCart::where(['user_id'=> $user->id, 'processed' => 0])->first();
        $this->subtotal = $this->cart->cart_price;
        $this->tax = $this->subtotal * 0.18;
        $this->total = $this->subtotal + $this->storePickup + $this->tax;

        // Generate PaymentIntent when component loads
        $this->createPaymentIntent();
    }

    public function createPaymentIntent()
    {
        $stripeSecret = config('services.stripe.secret');

        $response = Http::withBasicAuth($stripeSecret, '')
            ->asForm()
            ->post('https://api.stripe.com/v1/payment_intents', [
                'amount' => intval($this->total * 100),
                'currency' => 'usd',
                'payment_method_types' => ['card'],
            ]);

        if ($response->successful()) {
            $this->clientSecret = $response->json('client_secret');
        } else {
            logger()->error('Stripe error', ['response' => $response->body()]);
            $this->addError('stripe', 'Payment setup failed.');
        }
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
