<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LeadController extends Controller
{
    protected string $token = 'ba67df6a-a17c-476f-8e95-bcdb75ed3958';
    protected string $domain= 'https://crm.belmar.pro';
    public function showForm(): View
    {
        return view('lead_form');
    }
    /**
     * @throws ValidationException
     * @throws ConnectionException
     */
    public function registration(Request $request): JsonResponse|Array
    {
        $request->merge([
            'ip' => $request->ip(),
            'box_id' => 28,
            'offer_id' => 5,
            'countryCode' => 'GB',
            'landingUrl' => 'TODO_domain',
            'password' => 'qwerty123',

        ]);

        $validatedData = Validator::make($request->all(), [
            'firstName'   => 'required|string|max:50',
            'lastName'    => 'required|string|max:50',
            'email'       => 'required|email',
            'phone'       => 'required|regex:/^\+?\d{10,15}$/',
            'countryCode' => 'required|string|size:2',
            'box_id'      => 'required|integer',
            'offer_id'    => 'required|integer',
            'landingUrl'  => 'required|string|max:50',
            'ip'          => 'required|string',
            'password'    => 'nullable|string|max:255',
            'language'    => 'nullable|string|max:10',
            'clickId'     => 'nullable|string|max:255',
            'quizAnswers' => 'nullable|string',
            'custom1'     => 'nullable|string|max:255',
            'custom2'     => 'nullable|string|max:255',
            'custom3'     => 'nullable|string|max:255',
        ]);

        if ($validatedData->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $validatedData->errors(),
            ], 422);
        }

        return $this->sendLead($validatedData->validated());
    }

    /**
     * @throws ConnectionException
     */
    public function sendLead(array $data)
    {
        $url = "$this->domain/api/v1/addlead";

        $response = Http::withHeaders([
            'token' => $this->token,
            'Content-Type' => 'application/json',
        ])->withOptions([
            'verify' => false,
        ])->post($url, $data);


        return $response->json();
    }

    /**
     * @throws ConnectionException
     */
    public function showLeads($requestBody = []): View
    {
        $url = "$this->domain/api/v1/getstatuses";

        $response = Http::withHeaders([
            'token' => $this->token,
            'Content-Type' => 'application/json',
        ])->withOptions([
            'verify' => false,
        ])->post($url, $requestBody);

        $responseBody = json_decode($response->getBody()->getContents(), true);

        $leads = [];

        if ($responseBody['status']) {
            foreach ($responseBody['data'] as $lead) {
                $leads[] = [
                    'id' => $lead['id'],
                    'email' => $lead['email'],
                    'status' => $lead['status'],
                    'ftd' => $lead['ftd'],
                ];
            }
        }

        return view('lead_list', compact('leads'));
    }

    /**
     * @throws ConnectionException
     */
    public function filterLeads(Request $request): View
    {
        $request = $request->all();
        $from = $request['from'];
        $to = $request['to'];

        $requestBody = [
            'date_from' => $from,
            'date_to' => $to,
        ];

        return $this->showLeads($requestBody);

    }
}
