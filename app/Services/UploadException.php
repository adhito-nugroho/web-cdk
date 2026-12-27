<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

/**
 * Kesalahan unggahan yang pesannya aman ditampilkan kepada admin.
 */
final class UploadException extends RuntimeException
{
}
