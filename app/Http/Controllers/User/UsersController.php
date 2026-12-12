<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Settings;
use App\Models\Ticket;
use App\Http\Requests\SupportTicketRequest;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Mail\NewNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Session;
class UsersController extends Controller
{

  public function verifyemail()
  {
    return view('auth.verify-email', [
      'title' => 'Verify Your email address',
    ]);
  }
  public function addusername(Request $request)
  {
    Validator::make($request, [
      'username' => ['required', 'unique:users,username'],
    ])->validate();

    User::where('id', Auth::user()->id)->update([
      'username' => $request['username'],
    ]);
    return redirect()->route('dashboard');
  }

  // Send a support ticket to the configured admin email.
  public function sendcontact(SupportTicketRequest $request)
  {
    $user = $request->user();
    $settings = Settings::where('id', '1')->firstOrFail();

    $ticket = null;

    // Persist when the migration has been applied. The fallback keeps the
    // existing email-based support flow working during deployment.
    if (Schema::hasTable('tickets')) {
      $ticket = Ticket::create([
        'user_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'subject' => $request->subject,
        'priority' => $request->selectPriority,
        'message' => $request->message,
        'alternative_email' => $request->alternative_email,
      ]);
    }

    $alternativeEmail = $request->alternative_email ?: 'Not provided';
    $message = '<p><strong>Ticket Title:</strong> ' . e($request->subject) . '</p>'
      . '<p><strong>Priority Level:</strong> ' . e(ucfirst($request->selectPriority)) . '</p>'
      . '<p><strong>Describe Your Issue:</strong></p>'
      . '<p>' . nl2br(e($request->message)) . '</p>'
      . '<p><strong>Account Email:</strong> ' . e($user->email ?: 'Not provided') . '</p>'
      . '<p><strong>Alternative Email:</strong> ' . e($alternativeEmail) . '</p>'
      . '<p><strong>Submitted By:</strong> ' . e($user->name ?: 'Not provided') . '</p>';

    $subject = 'New Support Ticket: ' . $request->subject;

    // Keep the existing project mailer and configured admin recipient.
    Mail::to($settings->contact_email)->send(new NewNotification($message, $subject, 'Admin'));

    return redirect()->back()
      ->with('success', 'Your support ticket was sent successfully!');
  }


  //Get downlines level
  public function getdownlines($array, $parent = 0, $level = 0)
  {
    $referedMembers = '';
    foreach ($array as $entry) {
      if ($entry->ref_by == $parent) {

        if ($level == 0) {
          $levelQuote = "Direct referral";
        } else {
          $levelQuote = "Indirect referral level $level";
        }

        $referedMembers .= "
                  <tr>
                  <td> $entry->name $entry->l_name </td> 
                  <td> $levelQuote </td>" .
          '<td>' . $this->getUserParent($entry->id) . '</td>' .
          '<td>' . $this->getUserStatus($entry->id) . '</td>
                  <td>' . $this->getUserRegDate($entry->id) . '</td>
                  </tr>';

        $referedMembers .= $this->getdownlines($array, $entry->id, $level + 1);
      }

      if ($level == 6) {
        break;
      }
    }
    return $referedMembers;
  }

  //Get user Parent
  function getUserParent($id)
  {
    $user = User::where('id', $id)->first();
    $parent = User::where('id', $user->ref_by)->first();
    if ($parent) {
      return "$parent->name $parent->l_name";
    } else {
      return "null";
    }
  }

  //Get user status
  function getUserStatus($id)
  {
    $user = User::where('id', $id)->first();

    return $user->status;
  }

  //Get User Registration Date
  function getUserRegDate($id)
  {
    $user = User::where('id', $id)->first();

    return $user->created_at;
  }
}