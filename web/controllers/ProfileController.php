<?php
class ProfileController {
    public function index(): void {
        if (!Session::check()) { header('Location: /login'); exit; }
        
        $user = Session::user();
        $userData = User::findById($user['id']);
        
        View::render('profile', [
            'user' => $userData,
            'items' => Inventory::getUserItems($user['id']),
            'lootboxes' => Lootbox::getAll(),
            'trades' => Trade::getUserHistory($user['id']),
            'flash' => Session::getFlash()
        ]);
    }
}