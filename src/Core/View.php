<?php
declare(strict_types=1);
function e(string|int|float $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
final class View {
    public function __construct(private string $directory, private array $common) {}
    public function render(string $template, array $data = []): void {
        extract(array_merge($this->common, $data), EXTR_SKIP);
        ob_start();
        require $this->directory . '/' . $template . '.php';
        $content = ob_get_clean();
        require $this->directory . '/layout.php';
    }
}
