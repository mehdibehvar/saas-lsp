<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\Comment\NoTrailingWhitespaceInCommentFixer;
use PhpCsFixer\Fixer\Phpdoc\NoEmptyPhpdocFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocIndentFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocLineSpanFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocNoEmptyReturnFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocReturnSelfReferenceFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocTrimConsecutiveBlankLineSeparationFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocTrimFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocTypesFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocVarWithoutNameFixer;
use PhpCsFixer\Fixer\PhpUnit\PhpUnitMethodCasingFixer;
use Symplify\CodingStandard\Fixer\Commenting\RemoveUselessDefaultCommentFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return function (ECSConfig $ecsConfig): void {
    $ecsConfig->import('../vendor/symplify/easy-coding-standard/config/set/common/array.php');
    $ecsConfig->import('../vendor/symplify/easy-coding-standard/config/set/common/comments.php');
    $ecsConfig->import('../vendor/symplify/easy-coding-standard/config/set/common/control-structures.php');
    $ecsConfig->import('../vendor/symplify/easy-coding-standard/config/set/common/namespaces.php');
    $ecsConfig->import('../vendor/symplify/easy-coding-standard/config/set/common/phpunit.php');
    $ecsConfig->import('../vendor/symplify/easy-coding-standard/config/set/common/spaces.php');
    $ecsConfig->import('../vendor/symplify/easy-coding-standard/config/set/common/strict.php');

    $ecsConfig->skip([
        PhpUnitMethodCasingFixer::class => [
            '**/{tests,Tests}/**',
        ],
    ]);
    //Customize Dockblock configs
    $ecsConfig->rules([
        PhpdocLineSpanFixer::class,
        NoTrailingWhitespaceInCommentFixer::class,
        PhpdocTrimConsecutiveBlankLineSeparationFixer::class,
        PhpdocTrimFixer::class,
        NoEmptyPhpdocFixer::class,
        PhpdocNoEmptyReturnFixer::class,
        PhpdocIndentFixer::class,
        PhpdocTypesFixer::class,
        PhpdocReturnSelfReferenceFixer::class,
        PhpdocVarWithoutNameFixer::class,
        RemoveUselessDefaultCommentFixer::class,
    ]);
};
