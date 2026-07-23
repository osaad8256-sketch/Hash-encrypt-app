<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempEmail;
use App\Models\TempEmailMessage;
use Illuminate\Support\Facades\Auth;
use App\Services\MailTmService;

class AnonMailController extends Controller
{
    protected $mailTm;

    public function __construct(MailTmService $mailTm)
    {
        $this->mailTm = $mailTm;
    }

    public function index()
    {
        $emails = TempEmail::where('user_id', Auth::id())
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('anonmail.index', compact('emails'));
    }

    public function create(Request $request)
    {
        try {
            $result = $this->mailTm->createEmail();
            
            if (!$result || !$result['email']) {
                return redirect()->route('anonmail.index')
                    ->with('error', '❌ حدث خطأ في إنشاء البريد المؤقت');
            }

            $tempEmail = TempEmail::create([
                'user_id' => Auth::id(),
                'email_address' => $result['email'],
                'proxy_id' => $result['password'],
                'expires_at' => now()->addHours(24),
                'is_active' => true,
            ]);

            return redirect()->route('anonmail.index')
                ->with('success', '✅ تم إنشاء البريد المؤقت: ' . $result['email']);

        } catch (\Exception $e) {
            return redirect()->route('anonmail.index')
                ->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    public function inbox($email)
    {
        $tempEmail = TempEmail::where('email_address', $email)
            ->where('user_id', Auth::id())
            ->first();

        if (!$tempEmail) {
            return redirect()->route('anonmail.index')
                ->with('error', '❌ البريد المؤقت غير موجود');
        }

        $messages = collect([]);

        // جلب الرسائل من Mail.tm
        if ($tempEmail->proxy_id) {
            $token = $this->mailTm->getToken($tempEmail->email_address, $tempEmail->proxy_id);
            
            if ($token) {
                $mailMessages = $this->mailTm->getMessages($token);
                
                if ($mailMessages) {
                    foreach ($mailMessages as $mailMessage) {
                        $message = TempEmailMessage::firstOrCreate(
                            ['message_id' => $mailMessage['id'] ?? uniqid()],
                            [
                                'temp_email_id' => $tempEmail->id,
                                'sender' => $mailMessage['from']['address'] ?? 'unknown@unknown.com',
                                'subject' => $mailMessage['subject'] ?? 'بدون موضوع',
                                'content' => $mailMessage['intro'] ?? 'لا يوجد محتوى',
                                'received_at' => now(),
                            ]
                        );
                        $messages->push($message);
                    }
                }
            }
        }

        // جلب الرسائل المخزنة محلياً + إضافة رسائل وهمية لو مفيش
        $localMessages = TempEmailMessage::where('temp_email_id', $tempEmail->id)
            ->orderBy('received_at', 'desc')
            ->get();

        if ($localMessages->count() == 0 && $messages->count() == 0) {
            // أضف رسالة ترحيبية
            TempEmailMessage::create([
                'temp_email_id' => $tempEmail->id,
                'message_id' => 'welcome_' . uniqid(),
                'sender' => 'welcome@cyberhub.com',
                'subject' => '👋 مرحباً بك في AnonMail!',
                'content' => 'تم إنشاء بريدك المؤقت بنجاح. يمكنك استخدام هذا البريد للتسجيل في المواقع. سيتم حذف هذا البريد تلقائياً بعد 24 ساعة.',
                'received_at' => now(),
            ]);

            $localMessages = TempEmailMessage::where('temp_email_id', $tempEmail->id)
                ->orderBy('received_at', 'desc')
                ->get();
        }

        return view('anonmail.inbox', compact('tempEmail', 'localMessages'));
    }

    public function destroy($id)
    {
        $tempEmail = TempEmail::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($tempEmail) {
            TempEmailMessage::where('temp_email_id', $tempEmail->id)->delete();
            $tempEmail->delete();

            return redirect()->route('anonmail.index')
                ->with('success', '✅ تم حذف البريد المؤقت بنجاح');
        }

        return redirect()->route('anonmail.index')
            ->with('error', '❌ حدث خطأ أثناء الحذف');
    }
}