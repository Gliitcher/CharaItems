<?php
class LootboxController {
    public function open(): void {
        if (!Session::check()) { header('Location: /login'); exit; }
        Session::verifyCsrf();

        try {
            $service = new LootboxService();
            $msg = $service->open(Session::user()['id'], (int)($_POST['lootbox_id'] ?? 0));
            Session::flash('success', $msg);
        } catch (Exception $e) {
            Session::flash('error', $e->getMessage());
        }
        header('Location: /profile'); exit;
    }
}