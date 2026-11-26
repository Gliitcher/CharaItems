<?php
class TradeController {
    public function send(): void {
        if (!Session::check()) { header('Location: /login'); exit; }
        Session::verifyCsrf();

        try {
            $service = new TradeService();
            $service->transfer(
                Session::user()['id'],
                trim($_POST['to_username'] ?? ''),
                (int)($_POST['item_id'] ?? 0),
                (int)($_POST['quantity'] ?? 1)
            );
            Session::flash('success', 'Предмет успешно передан!');
        } catch (Exception $e) {
            Session::flash('error', $e->getMessage());
        }
        header('Location: /profile'); exit;
    }
}