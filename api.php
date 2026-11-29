<?php
session_start();
header("Content-Type: application/json");
if (!isset($_SESSION["staff"])) { http_response_code(401); echo json_encode(["error"=>"Please sign in"]); exit; }
$file = __DIR__ . "/records.json";
if (!file_exists($file)) file_put_contents($file, json_encode(["appointments"=>[],"customers"=>[],"vehicles"=>[],"jobs"=>[],"invoices"=>[]]));
$data = json_decode(file_get_contents($file), true) ?: [];
$action = $_GET["action"] ?? "list";
$type = $_GET["type"] ?? "appointments";
$allowed = ["appointments","customers","vehicles","jobs","invoices"];
if (!in_array($type,$allowed)) { http_response_code(400); echo json_encode(["error"=>"Invalid record type"]); exit; }
if ($action === "list") { echo json_encode($data[$type] ?? []); exit; }
if ($action === "add" && $_SERVER["REQUEST_METHOD"] === "POST") {
  $input = json_decode(file_get_contents("php://input"), true) ?: [];
  $input["id"] = strtoupper(substr($type,0,3)) . "-" . rand(1000,9999);
  $input["created_at"] = date("Y-m-d H:i:s");
  $data[$type][] = $input;
  file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
  echo json_encode(["success"=>true,"record"=>$input]); exit;
}
http_response_code(400); echo json_encode(["error"=>"Unsupported action"]);
?>