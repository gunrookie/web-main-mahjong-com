<?php

final class SiteMeta
{
    private array $items;

    public function __construct(array $data)
    {
        $this->items = $data;
    }

    public static function fromDefaults(): self
    {
        return new self([
            'url'         => 'https://web-main-mahjong.com',
            'title'       => '麻将胡了',
            'locale'      => 'zh_CN',
            'charset'     => 'UTF-8',
            'description' => '提供经典麻将胡牌玩法与实时计分服务',
            'keywords'    => ['麻将', '胡了', '麻将胡了', '麻将游戏', 'web-main-mahjong'],
        ]);
    }

    public function get(string $key): mixed
    {
        return $this->items[$key] ?? null;
    }

    public function all(): array
    {
        return $this->items;
    }

    public function generateShortDescription(int $maxLen = 120): string
    {
        $url    = htmlspecialchars($this->items['url'], ENT_QUOTES | ENT_HTML5, $this->items['charset']);
        $title  = htmlspecialchars($this->items['title'], ENT_QUOTES | ENT_HTML5, $this->items['charset']);
        $desc   = htmlspecialchars($this->items['description'], ENT_QUOTES | ENT_HTML5, $this->items['charset']);
        $kws    = array_map(function ($kw) {
            return htmlspecialchars($kw, ENT_QUOTES | ENT_HTML5, $this->items['charset']);
        }, $this->items['keywords']);

        $parts = [
            "站点：{$title}",
            "地址：{$url}",
            "简介：{$desc}",
            "标签：" . implode('、', $kws),
        ];

        $raw = implode(' | ', $parts);

        if (mb_strlen($raw, $this->items['charset']) <= $maxLen) {
            return $raw;
        }

        $short = '';
        foreach ($parts as $part) {
            $candidate = $short . ($short === '' ? '' : ' | ') . $part;
            if (mb_strlen($candidate, $this->items['charset']) > $maxLen) {
                break;
            }
            $short = $candidate;
        }

        if (mb_strlen($short, $this->items['charset']) > $maxLen) {
            $short = mb_substr($short, 0, $maxLen - 3, $this->items['charset']) . '...';
        }

        return $short;
    }

    public function toHtmlMeta(): string
    {
        $charset = htmlspecialchars($this->items['charset'], ENT_QUOTES | ENT_HTML5);
        $desc    = htmlspecialchars($this->items['description'], ENT_QUOTES | ENT_HTML5, $charset);
        $kws     = htmlspecialchars(implode(', ', $this->items['keywords']), ENT_QUOTES | ENT_HTML5, $charset);
        $title   = htmlspecialchars($this->items['title'], ENT_QUOTES | ENT_HTML5, $charset);

        return <<<HTML
<meta charset="{$charset}">
<meta name="description" content="{$desc}">
<meta name="keywords" content="{$kws}">
<meta name="application-name" content="{$title}">
HTML;
    }
}

$meta = SiteMeta::fromDefaults();

echo "=== 完整配置 ===\n";
print_r($meta->all());

echo "\n=== 简短描述（默认长度） ===\n";
echo $meta->generateShortDescription() . "\n";

echo "\n=== 简短描述（限制60字符） ===\n";
echo $meta->generateShortDescription(60) . "\n";

echo "\n=== HTML Meta 标签 ===\n";
echo $meta->toHtmlMeta() . "\n";