<?php
declare(strict_types=1);
namespace TimoRoute\TV03;
final class AuthService {
    public function __construct(private \Store $store) {}
    public function findVerifiedUser(string $email, string $password): ?array {
        $email = strtolower(trim($email));
        foreach ($this->store->all('users') as $row) {
            if (strtolower($row['email']) === $email && password_verify($password, $row['password'])) {
                unset($row['password']); return $row;
            }
        }
        return null;
    }
    public function requireRole(?array $user, string ...$roles): void {
        if (!$user || !in_array($user['role'] ?? '', $roles, true)) throw new \RuntimeException('Không có quyền.');
    }
    // TODO: register customer only; validate unique email; password_hash; regenerate session ID.
    // TODO: admin CRUD and own-profile/password change. Do not add a lock flag without approved migration.
    // TODO: CSRF and session checks at every POST; re-check server-side authorization.
    public function login(string $email, string $password): void {
        // TODO: call findVerifiedUser, reject invalid credentials, regenerate ID, set $_SESSION['uid'].
        throw new \LogicException('TODO: login');
    }
    public function register(array $post): int {
        // TODO: validate name/email/password, force customer role, hash password; handle unique email race.
        throw new \LogicException('TODO: register');
    }
    public function logout(): void {
        // TODO: clear session and cookie; destroy session; router redirects to home.
        throw new \LogicException('TODO: logout');
    }
    public function listUsers(array $actor, string $query, int $page): array {
        // TODO: admin only; search, paginate, omit password hash from every result.
        throw new \LogicException('TODO: list users');
    }
    public function saveUser(array $actor, array $post, int $id=0): int {
        // TODO: admin-only add/edit, validate role, linked orders and unique email; hash new passwords.
        throw new \LogicException('TODO: save user');
    }
    public function deleteUser(array $actor, int $id): void {
        // TODO: deny self-delete; check linked customer_id/staff_id; no destructive cascade.
        throw new \LogicException('TODO: delete user');
    }
    public function updateProfile(array $actor, array $post): void {
        // TODO: update only actor's own name/email; revalidate uniqueness.
        throw new \LogicException('TODO: profile');
    }
    public function changePassword(array $actor, string $old, string $new): void {
        // TODO: re-fetch own password hash, verify old, hash new; regenerate session as agreed.
        throw new \LogicException('TODO: change password');
    }
}
