<?php

require_once 'settings.php';

// Função para processar o envio do Pixel
function process_pixel_event($dados) {
    send_event_pixel('Purchase', $dados);
}

if (isset($_GET['notify']) && $_GET['notify'] == 'mercadopago') {
    $json_event = file_get_contents('php://input', true);
    $event = json_decode($json_event);
    $mercadopago_access_token = $_settings->info('mercadopago_access_token');

    if (isset($event->type) && $event->type == 'payment') {
        $url = 'https://api.mercadopago.com/v1/payments/' . $event->data->id;
        $headers = ['Accept: application/json', 'Authorization: Bearer ' . $mercadopago_access_token];
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $resposta = curl_exec($ch);
        curl_close($ch);
        $payment_info = json_decode($resposta, true);
        $payment_id = $payment_info['id'] ?? null;
        $status = $payment_info['status'] ?? null;
        $payment_type = $payment_info['payment_type_id'] ?? null;
        $pedido_id = $payment_info['external_reference'] ?? null;

        if ($pedido_id) {
            $qry = $conn->query('SELECT o.status, o.product_id, o.total_amount, o.quantity, c.firstname, c.lastname, c.phone, o.referral_id
                                 FROM order_list o
                                 INNER JOIN customer_list c ON o.customer_id = c.id
                                 WHERE o.id = \'' . $pedido_id . '\'');

            if ($qry->num_rows > 0) {
                $row = $qry->fetch_assoc();
                $status_order = $row['status'];
                $product_id = $row['product_id'];
                $quantity = $row['quantity'];
                $total_amount = $row['total_amount'];
                $firstname = $row['firstname'];
                $lastname = $row['lastname'];
                $phone = '55' . $row['phone'];
                $ref = $row['referral_id'];
            }

            $product_list = $conn->query('SELECT pending_numbers, paid_numbers, qty_numbers
                                         FROM product_list
                                         WHERE id = \'' . $product_id . '\'');

            if ($product_list->num_rows > 0) {
                $row = $product_list->fetch_assoc();
                $pendingNumbers = $row['pending_numbers'];
                $updatePending = $pendingNumbers - $quantity;
                $paidNumbers = $row['paid_numbers'];
                $updatePaid = $paidNumbers + $quantity;
                $qty_numbers = $row['qty_numbers'];
            }

            if ($ref) {
                $referral = $conn->query('SELECT * FROM referral WHERE referral_code = \'' . $ref . '\'');

                if ($referral->num_rows > 0) {
                    $row = $referral->fetch_assoc();
                    $status_affiliate = $row['status'];
                    $percentage_affiliate = $row['percentage'];
                }
            }

            if ($status == 'approved' && $status_order == '1') {
                date_default_timezone_set('America/Sao_Paulo');
                $payment_date = date('Y-m-d H:i:s');
                $sql_ol = 'UPDATE order_list SET status = \'2\', date_updated = \'' . $payment_date . '\', whatsapp_status = \'\' WHERE id = \'' . $pedido_id . '\'';
                $conn->query($sql_ol);
                $sql_pl = 'UPDATE product_list SET pending_numbers = \'' . $updatePending . '\', paid_numbers = \'' . $updatePaid . '\' WHERE id = \'' . $product_id . '\'';
                $conn->query($sql_pl);

                if ($ref && isset($status_affiliate) && $status_affiliate == 1) {
                    $value = ($total_amount * $percentage_affiliate) / 100;
                    $aff_sql = 'UPDATE referral SET amount_pending = amount_pending + ' . $value . ' WHERE referral_code = \'' . $ref . '\'';
                    $conn->query($aff_sql);
                }

                $dados = [
                    'first_name' => $firstname,
                    'last_name'  => $lastname,
                    'phone'      => $phone,
                    'id'         => $pedido_id,
                    'total_amount' => $total_amount
                ];
                process_pixel_event($dados);
                order_email($_settings->info('email_purchase'), '[' . $_settings->info('name') . '] - Pagamento aprovado', $pedido_id);
            }
        }
    }
}

if (isset($_GET['notify']) && $_GET['notify'] == 'openpix') {
    $json_event = file_get_contents('php://input', true);
    $event = json_decode($json_event, true);
    $status = $event['charge']['status'] ?? null;
    $pedido_id = $event['charge']['correlationID'] ?? null;
    $eventName = $event['event'] ?? null;

    if ($eventName == 'OPENPIX:CHARGE_COMPLETED' && $status == 'COMPLETED') {
        $qry = $conn->query('SELECT o.status, o.product_id, o.total_amount, o.quantity, c.firstname, c.lastname, c.phone, o.referral_id
                             FROM order_list o
                             INNER JOIN customer_list c ON o.customer_id = c.id
                             WHERE o.id = \'' . $pedido_id . '\'');

        if ($qry->num_rows > 0) {
            $row = $qry->fetch_assoc();
            $status_order = $row['status'];
            $product_id = $row['product_id'];
            $quantity = $row['quantity'];
            $total_amount = $row['total_amount'];
            $firstname = $row['firstname'];
            $lastname = $row['lastname'];
            $phone = '55' . $row['phone'];
            $ref = $row['referral_id'];
        }

        $product_list = $conn->query('SELECT pending_numbers, paid_numbers, qty_numbers
                                     FROM product_list
                                     WHERE id = \'' . $product_id . '\'');

        if ($product_list->num_rows > 0) {
            $row = $product_list->fetch_assoc();
            $pendingNumbers = $row['pending_numbers'];
            $updatePending = $pendingNumbers - $quantity;
            $paidNumbers = $row['paid_numbers'];
            $updatePaid = $paidNumbers + $quantity;
            $qty_numbers = $row['qty_numbers'];
        }

        if ($ref) {
            $referral = $conn->query('SELECT * FROM referral WHERE referral_code = \'' . $ref . '\'');

            if ($referral->num_rows > 0) {
                $row = $referral->fetch_assoc();
                $status_affiliate = $row['status'];
                $percentage_affiliate = $row['percentage'];
            }
        }

        if ($status_order == '1') {
            date_default_timezone_set('America/Sao_Paulo');
            $payment_date = date('Y-m-d H:i:s');
            $sql_ol = 'UPDATE order_list SET status = \'2\', date_updated = \'' . $payment_date . '\', whatsapp_status = \'\' WHERE id = \'' . $pedido_id . '\'';
            $conn->query($sql_ol);
            $sql_pl = 'UPDATE product_list SET pending_numbers = \'' . $updatePending . '\', paid_numbers = \'' . $updatePaid . '\' WHERE id = \'' . $product_id . '\'';
            $conn->query($sql_pl);

            if ($ref && isset($status_affiliate) && $status_affiliate == 1) {
                $value = ($total_amount * $percentage_affiliate) / 100;
                $aff_sql = 'UPDATE referral SET amount_pending = amount_pending + ' . $value . ' WHERE referral_code = \'' . $ref . '\'';
                $conn->query($aff_sql);
            }

            $dados = [
                'first_name' => $firstname,
                'last_name'  => $lastname,
                'phone'      => $phone,
                'id'         => $pedido_id,
                'total_amount' => $total_amount
            ];
            process_pixel_event($dados);
            order_email($_settings->info('email_purchase'), '[' . $_settings->info('name') . '] - Pagamento aprovado', $pedido_id);
        }
    }
}

if (isset($_GET['notify']) && $_GET['notify'] == 'pay2m') {
    $json_event = file_get_contents('php://input', true);
    $event = json_decode($json_event, true);
    $status = $event['message']['status'] ?? null;
    $reference = $event['message']['reference_code'] ?? null;
    $eventName = $event['notification_type'] ?? null;
    $pedido_id = '';

    if ($eventName == 'PIX:QRCODE') {
        $getId = $conn->query('SELECT id FROM order_list WHERE id_mp = \'' . $reference . '\'');

        if ($getId->num_rows > 0) {
            $row = $getId->fetch_assoc();
            $pedido_id = $row['id'];
        }

        $qry = $conn->query('SELECT o.status, o.product_id, o.total_amount, o.quantity, c.firstname, c.lastname, c.phone, o.referral_id
                             FROM order_list o
                             INNER JOIN customer_list c ON o.customer_id = c.id
                             WHERE o.id = \'' . $pedido_id . '\'');

        if ($qry->num_rows > 0) {
            $row = $qry->fetch_assoc();
            $status_order = $row['status'];
            $product_id = $row['product_id'];
            $quantity = $row['quantity'];
            $total_amount = $row['total_amount'];
            $firstname = $row['firstname'];
            $lastname = $row['lastname'];
            $phone = '55' . $row['phone'];
            $ref = $row['referral_id'];
        }

        $product_list = $conn->query('SELECT pending_numbers, paid_numbers, qty_numbers
                                     FROM product_list
                                     WHERE id = \'' . $product_id . '\'');

        if ($product_list->num_rows > 0) {
            $row = $product_list->fetch_assoc();
            $pendingNumbers = $row['pending_numbers'];
            $updatePending = $pendingNumbers - $quantity;
            $paidNumbers = $row['paid_numbers'];
            $updatePaid = $paidNumbers + $quantity;
            $qty_numbers = $row['qty_numbers'];
        }

        if ($ref) {
            $referral = $conn->query('SELECT * FROM referral WHERE referral_code = \'' . $ref . '\'');

            if ($referral->num_rows > 0) {
                $row = $referral->fetch_assoc();
                $status_affiliate = $row['status'];
                $percentage_affiliate = $row['percentage'];
            }
        }

        if ($status == 'paid' && $status_order == '1') {
            date_default_timezone_set('America/Sao_Paulo');
            $payment_date = date('Y-m-d H:i:s');
            $sql_ol = 'UPDATE order_list SET status = \'2\', date_updated = \'' . $payment_date . '\', whatsapp_status = \'\' WHERE id = \'' . $pedido_id . '\'';
            $conn->query($sql_ol);
            $sql_pl = 'UPDATE product_list SET pending_numbers = \'' . $updatePending . '\', paid_numbers = \'' . $updatePaid . '\' WHERE id = \'' . $product_id . '\'';
            $conn->query($sql_pl);

            if ($ref && isset($status_affiliate) && $status_affiliate == 1) {
                $value = ($total_amount * $percentage_affiliate) / 100;
                $aff_sql = 'UPDATE referral SET amount_pending = amount_pending + ' . $value . ' WHERE referral_code = \'' . $ref . '\'';
                $conn->query($aff_sql);
            }

            $dados = [
                'first_name' => $firstname,
                'last_name'  => $lastname,
                'phone'      => $phone,
                'id'         => $pedido_id,
                'total_amount' => $total_amount
            ];
            process_pixel_event($dados);
            order_email($_settings->info('email_purchase'), '[' . $_settings->info('name') . '] - Pagamento aprovado', $pedido_id);
        }
    }
}

if (isset($_GET['notify']) && $_GET['notify'] == 'paggue') {
    $json_event = file_get_contents('php://input', true);
    $event = json_decode($json_event, true);
    $status = $event['status'] ?? null;
    $pedido_id = $event['external_id'] ?? null;

    $qry = $conn->query('SELECT o.status, o.product_id, o.total_amount, o.quantity, c.firstname, c.lastname, c.phone, o.referral_id
                         FROM order_list o
                         INNER JOIN customer_list c ON o.customer_id = c.id
                         WHERE o.id = \'' . $pedido_id . '\'');

    if ($qry->num_rows > 0) {
        $row = $qry->fetch_assoc();
        $status_order = $row['status'];
        $product_id = $row['product_id'];
        $quantity = $row['quantity'];
        $total_amount = $row['total_amount'];
        $firstname = $row['firstname'];
        $lastname = $row['lastname'];
        $phone = '55' . $row['phone'];
        $ref = $row['referral_id'];
    }

    $product_list = $conn->query('SELECT pending_numbers, paid_numbers, qty_numbers
                                 FROM product_list
                                 WHERE id = \'' . $product_id . '\'');

    if ($product_list->num_rows > 0) {
        $row = $product_list->fetch_assoc();
        $pendingNumbers = $row['pending_numbers'];
        $updatePending = $pendingNumbers - $quantity;
        $paidNumbers = $row['paid_numbers'];
        $updatePaid = $paidNumbers + $quantity;
        $qty_numbers = $row['qty_numbers'];
    }

    if ($ref) {
        $referral = $conn->query('SELECT * FROM referral WHERE referral_code = \'' . $ref . '\'');

        if ($referral->num_rows > 0) {
            $row = $referral->fetch_assoc();
            $status_affiliate = $row['status'];
            $percentage_affiliate = $row['percentage'];
        }
    }

    if ($status == '1' && $status_order == '1') {
        date_default_timezone_set('America/Sao_Paulo');
        $payment_date = date('Y-m-d H:i:s');
        $sql_ol = 'UPDATE order_list SET status = \'2\', date_updated = \'' . $payment_date . '\', whatsapp_status = \'\' WHERE id = \'' . $pedido_id . '\'';
        $conn->query($sql_ol);
        $sql_pl = 'UPDATE product_list SET pending_numbers = \'' . $updatePending . '\', paid_numbers = \'' . $updatePaid . '\' WHERE id = \'' . $product_id . '\'';
        $conn->query($sql_pl);

        if ($ref && isset($status_affiliate) && $status_affiliate == 1) {
            $value = ($total_amount * $percentage_affiliate) / 100;
            $aff_sql = 'UPDATE referral SET amount_pending = amount_pending + ' . $value . ' WHERE referral_code = \'' . $ref . '\'';
            $conn->query($aff_sql);
        }

        $dados = [
            'first_name' => $firstname,
            'last_name'  => $lastname,
            'phone'      => $phone,
            'id'         => $pedido_id,
            'total_amount' => $total_amount
        ];
        process_pixel_event($dados);
        order_email($_settings->info('email_purchase'), '[' . $_settings->info('name') . '] - Pagamento aprovado', $pedido_id);
    }
}

if (isset($_GET['notify']) && $_GET['notify'] == 'gerencianet') {
    $postData = json_decode(file_get_contents('php://input'));
    
    if ($postData) {
        if (isset($postData->evento) && isset($postData->data_criacao)) {
            header('HTTP/1.0 200 OK');
            exit();
        }

        $pixPaymentData = $postData->pix ?? null;

        if (empty($pixPaymentData)) {
            exit();
        } else {
            $txID = $pixPaymentData[0]->txid ?? null;
            $e2eID = $pixPaymentData[0]->endToEndId ?? null;

            if ($txID) {
                $qry = $conn->query('SELECT o.status, o.product_id, o.total_amount, o.quantity, c.firstname, c.lastname, c.phone, o.referral_id
                                     FROM order_list o
                                     INNER JOIN customer_list c ON o.customer_id = c.id
                                     WHERE o.txid = \'' . $txID . '\'');

                if ($qry->num_rows > 0) {
                    $row = $qry->fetch_assoc();
                    $status_order = $row['status'];
                    $product_id = $row['product_id'];
                    $quantity = $row['quantity'];
                    $total_amount = $row['total_amount'];
                    $firstname = $row['firstname'];
                    $lastname = $row['lastname'];
                    $phone = '55' . $row['phone'];
                    $ref = $row['referral_id'];
                }

                $product_list = $conn->query('SELECT pending_numbers, paid_numbers, qty_numbers
                                             FROM product_list
                                             WHERE id = \'' . $product_id . '\'');

                if ($product_list->num_rows > 0) {
                    $row = $product_list->fetch_assoc();
                    $pendingNumbers = $row['pending_numbers'];
                    $updatePending = $pendingNumbers - $quantity;
                    $paidNumbers = $row['paid_numbers'];
                    $updatePaid = $paidNumbers + $quantity;
                    $qty_numbers = $row['qty_numbers'];
                }

                if ($ref) {
                    $referral = $conn->query('SELECT * FROM referral WHERE referral_code = \'' . $ref . '\'');

                    if ($referral->num_rows > 0) {
                        $row = $referral->fetch_assoc();
                        $status_affiliate = $row['status'];
                        $percentage_affiliate = $row['percentage'];
                    }
                }

                if ($status_order == '1') {
                    date_default_timezone_set('America/Sao_Paulo');
                    $payment_date = date('Y-m-d H:i:s');
                    $sql_ol = 'UPDATE order_list SET status = \'2\', date_updated = \'' . $payment_date . '\', whatsapp_status = \'\' WHERE txid = \'' . $txID . '\'';
                    $conn->query($sql_ol);
                    $sql_pl = 'UPDATE product_list SET pending_numbers = \'' . $updatePending . '\', paid_numbers = \'' . $updatePaid . '\' WHERE id = \'' . $product_id . '\'';
                    $conn->query($sql_pl);

                    if ($ref && isset($status_affiliate) && $status_affiliate == 1) {
                        $value = ($total_amount * $percentage_affiliate) / 100;
                        $aff_sql = 'UPDATE referral SET amount_pending = amount_pending + ' . $value . ' WHERE referral_code = \'' . $ref . '\'';
                        $conn->query($aff_sql);
                    }

                    $dados = [
                        'first_name' => $firstname,
                        'last_name'  => $lastname,
                        'phone'      => $phone,
                        'id'         => $pedido_id,
                        'total_amount' => $total_amount
                    ];
                    process_pixel_event($dados);
                    order_email($_settings->info('email_purchase'), '[' . $_settings->info('name') . '] - Pagamento aprovado', $pedido_id);
                }
            }
        }
    }
}

?>
