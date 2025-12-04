<?php

declare(strict_types=1);
/**
 * This file is part of tgkw-adc.
 *
 * @link     https://www.tgkw.com
 * @document https://hyperf.wiki
 */

namespace TgkwAdc\HyperfCaptcha;

interface CaptchaInterface
{
    /**
     * 创建图片验证码
     * @param string $key (请求标识+验证类型)
     */
    public function create(string $key): string;

    /**
     * 验证图片验证码
     * @param string $key (请求标识+验证类型)
     */
    public function verify(string $key, string $value): bool;
}
