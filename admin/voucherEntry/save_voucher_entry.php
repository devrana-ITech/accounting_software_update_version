<?php
require_once('../config.php');

header('Content-Type: application/json; charset=utf-8');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method.');
    }

    $conn->set_charset("utf8mb4");

    $journal_date       = $_POST['journal_date'] ?? '';
    $voucher_number     = $_POST['voucher_number'] ?? '';
    $description        = $_POST['description'] ?? '';
    $source_fund        = $_POST['source_fund'] ?? '';
    $dli_type           = $_POST['dli_type'] ?? '';
    $component_number   = $_POST['component_number'] ?? '';
    $category_number    = $_POST['category_number'] ?? '';
    $payee_name         = $_POST['payee_name'] ?? '';

    $net_amt            = $_POST['net_amt'] ?? 0;
    $vat_deduction      = $_POST['vat_deduction'] ?? 0;
    $it_deduction       = $_POST['it_deduction'] ?? 0;
    $sc_deduction       = $_POST['sc_deduction'] ?? 0;
    $security_deduction = $_POST['security_deduction'] ?? 0;
    $comm_deduction     = $_POST['comm_deduction'] ?? 0;

    $chq_number         = $_POST['chq_number'] ?? '';
    $chq_number_tax     = $_POST['chq_number_tax'] ?? '';

    $pkg_number         = !empty($_POST['pkg_number'])
                          ? $_POST['pkg_number'] : null;

    $exp_type           = $_POST['exp_type'] ?? '';
    $exp_group          = $_POST['exp_group'] ?? '';

    $gross_amt          = $_POST['gross_amt'] ?? 0;
    $dollar             = $_POST['dollar'] ?? 0;


    // Validation
    if (
        empty($journal_date) ||
        empty($voucher_number) ||
        empty($description) ||
        empty($component_number) ||
        empty($category_number) ||
        empty($payee_name)
    ) {
        throw new Exception('Please fill all required fields.');
    }


    $sql = "INSERT INTO voucher_entries (
        journal_date,
        voucher_number,
        description,
        source_fund,
        dli_type,
        component_number,
        category_number,
        payee_name,
        net_amt,
        vat_deduction,
        it_deduction,
        sc_deduction,
        security_deduction,
        comm_deduction,
        chq_number,
        chq_number_tax,
        pkg_number,
        exp_type,
        exp_group,
        gross_amt,
        dollar
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sisssiiiddddddssiiidd",
        $journal_date,
        $voucher_number,
        $description,
        $source_fund,
        $dli_type,
        $component_number,
        $category_number,
        $payee_name,
        $net_amt,
        $vat_deduction,
        $it_deduction,
        $sc_deduction,
        $security_deduction,
        $comm_deduction,
        $chq_number,
        $chq_number_tax,
        $pkg_number,
        $exp_type,
        $exp_group,
        $gross_amt,
        $dollar
    );

    $stmt->execute();

    echo json_encode([
        'status' => 'success',
        'message' => 'Voucher successfully saved!',
        'id' => $stmt->insert_id
    ]);

    $stmt->close();

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);

}

$conn->close();
exit;
?>
