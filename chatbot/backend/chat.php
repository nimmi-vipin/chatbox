<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$message = strtolower(trim($input['message'] ?? ''));

if (empty($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is required']);
    exit;
}

function generateClaimRef(): string {
    return 'CLM-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
}

function getResponse(string $message): array {
    if (preg_match('/\b(hi|hello|hey|menu|start|back)\b/', $message)) {
        return [
            'text' => "Hi there! I'm your claims assistant. I can help you lodge a new claim, check an existing claim status, or answer questions about your policy. What would you like to do today?",
            'quick' => ['Lodge a new claim', 'Check claim status', 'Policy questions', 'Speak to an agent']
        ];
    }

    if (preg_match('/\b(lodge|new claim|start claim)\b/', $message)) {
        return [
            'text' => "Sure, I can help you lodge a new claim. What type of claim are you lodging?",
            'quick' => ['Vehicle / Motor', 'Home & Contents', 'Health / Medical', 'Travel']
        ];
    }

    if (preg_match('/\b(vehicle|motor|car|accident)\b/', $message)) {
        $ref = generateClaimRef();
        return [
            'text' => "Got it — a vehicle claim. Please provide your policy number and a brief description of the incident. Our team will review and contact you within 2 business days.\n\nClaim reference: {$ref} has been created.",
            'tag' => 'Claim lodged',
            'claim_ref' => $ref,
            'quick' => ['Lodge another claim', 'Check claim status', 'Back to menu']
        ];
    }

    if (preg_match('/\b(home|contents|house|property)\b/', $message)) {
        $ref = generateClaimRef();
        return [
            'text' => "For a home & contents claim, please have your policy number and photos of the damage ready. Our assessor will contact you to schedule an inspection.\n\nClaim reference: {$ref} has been created.",
            'tag' => 'Claim lodged',
            'claim_ref' => $ref,
            'quick' => ['Lodge another claim', 'Check claim status', 'Back to menu']
        ];
    }

    if (preg_match('/\b(health|medical|hospital)\b/', $message)) {
        $ref = generateClaimRef();
        return [
            'text' => "For health or medical claims, please upload your receipts and referral documents. Your claim will be assessed within 5 business days.\n\nClaim reference: {$ref} has been created.",
            'tag' => 'Claim lodged',
            'claim_ref' => $ref,
            'quick' => ['Lodge another claim', 'Check claim status', 'Back to menu']
        ];
    }

    if (preg_match('/\b(travel|trip|holiday|overseas)\b/', $message)) {
        $ref = generateClaimRef();
        return [
            'text' => "For a travel claim, I'll need your travel dates, destination, and nature of the claim (cancellation, medical, lost luggage etc).\n\nClaim reference: {$ref} has been created.",
            'tag' => 'Claim lodged',
            'claim_ref' => $ref,
            'quick' => ['Lodge another claim', 'Check claim status', 'Back to menu']
        ];
    }

    if (preg_match('/\b(status|check|existing|track)\b/', $message)) {
        return [
            'text' => "To check your claim status, please enter your claim reference number (e.g. CLM-2026-XXXX). Sample statuses:\n\n• CLM-2026-AB1234 — Under review\n• CLM-2026-CD5678 — Approved, payment processing",
            'quick' => ['Lodge a new claim', 'Policy questions', 'Back to menu']
        ];
    }

    if (preg_match('/\b(policy|coverage|renewal|payment|update|detail)\b/', $message)) {
        return [
            'text' => "I can help with policy questions. Common topics:\n\n• What's covered under my policy?\n• How do I update my details?\n• When does my policy renew?\n• Premium payment options",
            'quick' => ['Coverage details', 'Update details', 'Renewal date', 'Payment options']
        ];
    }

    if (preg_match('/\b(agent|human|speak|call|person)\b/', $message)) {
        return [
            'text' => "I'll connect you with one of our agents. Available Mon–Fri 9am–5pm AEST.\n\nPhone: 1800 XXX XXX\nEmail: claims@insureco.com.au\n\nCurrent wait time: ~4 minutes.",
            'quick' => ['Back to menu']
        ];
    }

    return [
        'text' => "I'm here to help with your insurance claims. You can ask me about lodging a claim, checking status, or policy questions.",
        'quick' => ['Lodge a new claim', 'Check claim status', 'Policy questions']
    ];
}

$response = getResponse($message);
$response['timestamp'] = date('H:i');

echo json_encode($response);
