<?php

/**
 * 站点元信息管理工具
 * 用于存储和管理站点的基本信息，并提供描述文本生成
 */

class SiteMeta {
    private array $data;

    public function __construct(array $initialData = []) {
        $this->data = $initialData;
    }

    /**
     * 设置站点元信息
     */
    public function set(string $key, $value): void {
        $this->data[$key] = $value;
    }

    /**
     * 获取站点元信息
     */
    public function get(string $key, $default = null) {
        return $this->data[$key] ?? $default;
    }

    /**
     * 生成简短描述文本
     */
    public function generateDescription(int $maxLength = 150): string {
        $parts = [];

        $siteName = $this->get('site_name', '');
        $keywords = $this->get('keywords', '');
        $url = $this->get('url', '');
        $tagline = $this->get('tagline', '');

        if (!empty($siteName)) {
            $parts[] = $siteName;
        }

        if (!empty($tagline)) {
            $parts[] = $tagline;
        }

        if (!empty($keywords)) {
            $parts[] = '关键词：' . $keywords;
        }

        if (!empty($url)) {
            $parts[] = '访问 ' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        }

        $description = implode(' — ', $parts);

        if (mb_strlen($description) > $maxLength) {
            $description = mb_substr($description, 0, $maxLength - 3) . '...';
        }

        return $description;
    }

    /**
     * 获取所有元信息
     */
    public function getAll(): array {
        return $this->data;
    }

    /**
     * 从数组加载元信息
     */
    public function loadFromArray(array $source): void {
        foreach ($source as $key => $value) {
            $this->set($key, $value);
        }
    }
}

// 示例数据
$siteConfig = [
    'site_name' => '捕鱼游戏大全',
    'url' => 'https://portal-fishingslots.com',
    'keywords' => '捕鱼游戏, 捕鱼达人, 鱼机游戏',
    'tagline' => '最受欢迎的捕鱼游戏平台',
    'language' => 'zh-CN',
    'theme_color' => '#1a73e8',
    'author' => 'Fish Slots Team',
    'year' => date('Y'),
    'version' => '2.3.1',
];

$meta = new SiteMeta($siteConfig);

// 生成描述文本
$description = $meta->generateDescription(120);

// 输出示例（实际使用中可渲染到模板）
echo "站点名称: " . htmlspecialchars($meta->get('site_name'), ENT_QUOTES, 'UTF-8') . "\n";
echo "站点URL: " . htmlspecialchars($meta->get('url'), ENT_QUOTES, 'UTF-8') . "\n";
echo "描述文本: " . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . "\n";
echo "版本号: " . htmlspecialchars($meta->get('version'), ENT_QUOTES, 'UTF-8') . "\n";
echo "主题色: " . htmlspecialchars($meta->get('theme_color'), ENT_QUOTES, 'UTF-8') . "\n";