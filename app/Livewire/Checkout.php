<?php

namespace App\Livewire;

use App\Models\Cart as ModelsCart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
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
        $this->cart = ModelsCart::where('user_id', $user->id)->first();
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
            logger('Stripe client_secret created:', [$this->clientSecret]);
        } else {
            logger()->error('Stripe error', ['response' => $response->body()]);
            $this->addError('stripe', 'Payment setup failed.');
        }
    }


    #[On('paymentSuccess')]
    public function paymentSuccess($payload)
    {
        // You can validate/record transaction here
        $this->cart->update([
            'is_paid' => true,
            'payment_intent_id' => $payload['paymentIntent']['id'],
        ]);

        session()->flash('success', 'Payment completed successfully.');
        return redirect()->to('/thank-you');
    }


    public function render()
    {
        return view('livewire.checkout');
    }
}
