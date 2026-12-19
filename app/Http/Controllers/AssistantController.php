<?php
namespace App\Http\Controllers;
use App\Services\IncidentAssistant;
use Illuminate\Http\Request;
class AssistantController {
 public function __invoke(Request $r, IncidentAssistant $assistant){$data=$r->validate(['description'=>'required|string|min:10|max:2000']);return response()->json($assistant->suggest($data['description']));}
}
