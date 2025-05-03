<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

 
    protected $fillable = [
        'user_id',
        'status',
        'total_amount',
        'shipping_address',
        'payment_method',
        'full_name',
        'city',
        'phone',
    ];
    protected $appends=['payment_status','payment_method_txt'];
    
    protected $casts = [
        'total_amount' => 'double',
        'status' => 'string',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderLines()
    {
        return $this->hasMany(OrderLine::class);
    }

    

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }


  
    function getPaymentMethodTxtAttribute(){

        switch ($this->payment_method) {
            case 'cash':
                return "Paiement à la livraison";
                break;
            
            default:
                return "Paiement en ligne";
            break;
        }
    }
    function getPaymentStatusAttribute(){
       
        if ($this->payments()->exists()) {
            return "Payé";
        }else{
            if($this->payment_method=='cash'){
                return "En attente de paiement à la livraison";
            }else{
                $route= route('payment.konnect', $this->id);
                $token=csrf_token();
                return <<<HTML
                    <div id="konnect-form" class="mt-3">
                        <form method="POST">
                            <input type="hidden" name="_token" value="$token">
                            <button   type="submit" class="  h-[50px] p-8 bg-qyellow text-qblack font-semibold rounded ml-2 hover:bg-yellow-400 transition" style="    padding-left: 20px;     padding-right: 20px;"
                                formaction="$route">
                                Payer via konnect
                            </button>
                        </form>
                    </div>
                 HTML;
            }
          
           

        }
    }
}


