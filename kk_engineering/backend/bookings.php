<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $service_id = $data['service_id'];
    $preferred_date = $data['preferred_date'];
    $location = $data['location'];
    $client_id = $data['client_id'];

    $url = "https://zeanlobdglbzzilugzbo.supabase.co/rest/v1/service_bookings";
    $apiKey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InplYW5sb2JkZ2xienppbHVnemJvIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1NTQxODY2NiwiZXhwIjoyMDcwOTk0NjY2fQ.F7CXDynt5J5PWvzTJk3O3e8FrNfuhsq3JnCwZtCCplg"; // Use service role key

    $payload = json_encode([
        "client_id" => $client_id,
        "service_id" => $service_id,
        "preferred_date" => $preferred_date,
        "location" => $location,
        "status" => "Pending",
        "booking_time" => date("Y-m-d H:i:s")
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "apikey: $apiKey",
        "Authorization: Bearer $apiKey",
        "Prefer: return=representation"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Show debug info
    echo json_encode([
        "http_code" => $http_code,
        "sent_data" => json_decode($payload, true),
        "response" => json_decode($response, true)
    ]);
}
?>
