<?php

declare(strict_types=1);

namespace Museum\Application;

use RuntimeException;

/** Файл не принят; сообщение написано для администратора и показывается в форме. */
final class UploadRejected extends RuntimeException
{
}
