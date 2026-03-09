<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use BotMan\Botman\Botman;
use BotMan\BotMan\Messages\Incoming\Answer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PHPMailer\PHPMailer\PHPMailer;

class UserController extends Controller
{
    function sdata(Request $request){
        $name=$request->input('user_name');
       // echo $name;
        $email=$request->input('user_email');
       // echo $email;
        $Mobile_No=$request->input('mob_no');
       // echo $Mobile_No;
        $pass=$request->input('pass');
       // echo $password;
        $confirm_password=$request->input('confirm_pass');
      
        DB::table('user_data')->insert([
            'user_name'=>$name,
            'user_email'=>$email,
            'mob_no'=>"123",
            'pass'=>$pass,
        ]);
       // echo "Hi i m in ITM";
         // echo $confirm_password;
        
    }
    function lgadmin(Request $request){
        $pass=$request->input('password');
       $email=$request->input('user_email');

        // echo $password;
        // echo $email;

        $user = DB::table('user_data')
        ->where('user_email',$email)
        ->where('pass',$pass)
        ->first();

if($user){
    session(['em'=> $user->user_email]);
    session(['cname'=> $user->user_name]);


   return redirect()->Back()->with('Success','Login Successfully');
}
else{
    return redirect()->Back()->with('Fail','Login Not Successfully');
}
    }


function logout(){
    session::flush();
    return view('home');}

function user_view(){
    $user = DB::table('user_data')
    ->get();
    // echo $user;
    return view('user_view',compact('user'));
}
function get_menu(){
    $menu = DB::table('tbl_product')
    ->get();
    // echo $user;
    return view('menu',compact('menu'));
}

function add_product(request $request){
    $pro_name = $request->input('pro_name');
    $pro_price = $request->input('pro_price');

    $cheque_docui = $request->file('pro_img');
    $chequeDocuName = 'image'.time().'.'. $cheque_docui->getClientOriginalExtension();
    $cheque_docui->move(public_path('myimage/'),$chequeDocuName);

    DB::table('tbl_product')->insert(
        [
            'pro_name'=>$pro_name,
            'pro_price'=>$pro_price,
            'pro_img'=>$chequeDocuName
        ]    );

        return redirect()->back()->with('Success','Data and Image added Successfully');
}



function addcart($pid)
    {
        $pid = $pid;
        $user = DB::table('cart')
        ->where('product_id',$pid)
        ->first();
        
        if(!$user){
            DB::table('cart')->insert([     
                'product_id'=>$pid
            ]);

            return redirect()->Back()->with('Success','Added in Cart Successfully');
        } 
        else{
            
            return redirect()->back()->with('Fail',' Alredy in Your Cart');
        }    
    }


  function view_cart(){
    $user2 = DB::table('cart')
    ->join('tbl_product', 'cart.product_id', '=', 'tbl_product.pid')
    ->select(
        'cart.quantity as Quantity', 
        'cart.product_id as cart_id', 
        'cart.cart_id as cid',
        'tbl_product.pro_name', 
        'tbl_product.pro_price', 
        'cart.quantity'
    )
    ->get();
    return view('view_cart',compact ('user2'));
    }

    function removecart($cart_id)
    {
        $cid = $cart_id;
        $user2 = DB::table('cart')
        ->where('cart_id',$cid)
        ->delete();
        
        if($user2){
        

            return redirect()->Back()->with('Success','Removed from Cart Successfully');
        } 
        else{
            
            return redirect()->back()->with('Fail',' Cannot be removed from Cart');
        }    
    }

    function plusqty($cid,$quantity)
    {
        $newqty = $quantity+1;

        $user = DB::table('cart')
        ->where('cart_id',$cid)
        ->update([    
            'quantity'=>$newqty
        ]);
        
        if($user){
        

            return redirect()->Back()->with('Success','Updated Successfully');
        } 
        else{
            
            return redirect()->back()->with('Fail',' Cannot be updated');
        }    
    }

    function minqty($cid,$quantity)
    {
        if($quantity>=1){
            $newqty = $quantity-1;
        }
        else{
            return redirect()->back()->with('Fail',' Item cannot be less than 1');
        }

        $user = DB::table('cart')
        ->where('cart_id',$cid)
        ->update([    
            'quantity'=>$newqty
        ]);
        
        if($user){

            return redirect()->Back()->with('Success','Updated Successfully');
        } 
        else{
            return redirect()->back()->with('Fail',' Cannot be updated');
        }    
    }


    function finalorder(){
        echo "I'm in the order page";
    }

    function callback(Request $request)
    {
        $oid=rand(10000,99999);
        $user = DB::table('cart')
        ->get();

        foreach($user as $u){
            DB::table('order_table')->insert([
                'trans_id' => $oid,
                'p_id' => $u->cart_id,
                'ord_quantity' => $u->quantity,

            ]);
            DB::table('cart')
            ->delete();
            return redirect()->Back()->with('Success','Removed Successfully');
        }
    }

    function forgotpass(Request $request)  
	{
        $email=$request->input('email');
		
        $user=DB::table(table: 'user_data')
        ->where('user_email',$email)
        ->first();
		
		
        if($user){
        $email=$user->user_email;
        $pass=$user->pass;
		
        $mail = new PHPMailer;
        $headers = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $mail->SMTPDebug = 3;
        $mail->isSMTP();
        $mail->Host = env('MAIL_HOST');
        $mail->SMTPAuth = true;
        $mail->Username = env('MAIL_USERNAME');
        $mail->Password = env('MAIL_PASSWORD');
        $mail->SMTPSecure = env('MAIL_ENCRYPTION');
        $mail->Port = env('MAIL_PORT');
        $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        $mail->addAddress( $email,);
        $mail->isHTML(true);
        $mail->Subject = "Login";
        $mail->Body    = "Hello, User Your Password is--->>" . $pass . ".";
        $mail->send();
        return redirect('/')->with('success','Email has been sent.');
        }
        else{
        return redirect()->back()->with('wrong','wrong Email Id.');
        }

    }

    
        public function handle()
        {
            $botman =app('botman');

            $botman->hears('{message}',function($botman,$message){
                
                if($message=="hi"){
                    $this->askName($botman);
                }
                else{   
                    $faqData=json_decode(file_get_contents(storage_path('app/faq.json')),true);

                    foreach($faqData as $faq){
                        if(stripos($faq['question'],$message)!==false){
                            $botman->reply($faq['answer']);
                            return;
                        }
                    }

                    // $botman->reply("I don't understand what you mean.");
                    
                }
            });
            $botman->listen();
        }

        public function askName($botman)
        {
          //  echo "hi";
            $botman->ask('What is your name?', function (Answer $answer) {
                // Save the result
                $name = $answer->getText();
                $this->say('Hello '.$name);
            });
        }
    
    }

