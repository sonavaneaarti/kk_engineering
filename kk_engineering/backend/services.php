<?php
// Fetch services from Supabase using CURL
$url = "https://zeanlobdglbzzilugzbo.supabase.co/rest/v1/services?select=service_id,service_name";
$apiKey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InplYW5sb2JkZ2xienppbHVnemJvIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1NTQxODY2NiwiZXhwIjoyMDcwOTk0NjY2fQ.F7CXDynt5J5PWvzTJk3O3e8FrNfuhsq3JnCwZtCCplg"; // Service Role Key from Supabase

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "apikey: $apiKey",
    "Authorization: Bearer $apiKey"
]);

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
