<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Media\Enums;

enum MimeTypeEnum: string
{
    // Image MIME Types
    case IMAGE_JPEG    = 'image/jpeg';
    case IMAGE_JPG     = 'image/jpg';
    case IMAGE_PNG     = 'image/png';
    case IMAGE_BMP     = 'image/bmp';
    case IMAGE_TIFF    = 'image/tiff';
    case IMAGE_TIF     = 'image/tif';
    case IMAGE_GIF     = 'image/gif';
    case IMAGE_SVG_XML = 'image/svg+xml';
    case IMAGE_SVG     = 'image/svg';
    case IMAGE_WEBP    = 'image/webp';

    // Video MIME Types
    case VIDEO_MP4       = 'video/mp4';
    case VIDEO_QUICKTIME = 'video/quicktime';
    case VIDEO_X_AVI     = 'video/x-msvideo';
    case VIDEO_WMV       = 'video/x-ms-wmv';
    case VIDEO_FLV       = 'video/x-flv';
    case VIDEO_WEBM      = 'video/webm';
    case VIDEO_3GPP      = 'video/3gpp';
    case VIDEO_3GPP2     = 'video/3gpp2';
    case VIDEO_OGG       = 'video/ogg';
    case VIDEO_AVI       = 'video/avi';
    case VIDEO_MPEG      = 'video/mpeg';
    case VIDEO_MKV       = 'video/x-matroska';
    case VIDEO_ASF       = 'video/x-ms-asf';
    case VIDEO_M4V       = 'video/x-m4v';

    // Audio MIME Types
    case AUDIO_MPEG     = 'audio/mpeg';
    case AUDIO_MP3      = 'audio/mp3';
    case AUDIO_WAV      = 'audio/wav';
    case AUDIO_X_WAV    = 'audio/x-wav';
    case AUDIO_X_PN_WAV = 'audio/x-pn-wav';
    case AUDIO_OGG      = 'audio/ogg';
    case AUDIO_X_AAC    = 'audio/x-aac';
    case AUDIO_X_M4A    = 'audio/x-m4a';
    case AUDIO_X_MS_WMA = 'audio/x-ms-wma';
    case AUDIO_X_MS_WAX = 'audio/x-ms-wax';
    case AUDIO_X_MS_WMV = 'audio/x-ms-wmv';
    case AUDIO_X_MS_WVX = 'audio/x-ms-wvx';
    case AUDIO_X_MS_ASX = 'audio/x-ms-asx';
    case AUDIO_X_MS_ASF = 'audio/x-ms-asf';

    // Document MIME Types
    case DOCUMENT_PDF              = 'application/pdf';
    case DOCUMENT_WORD             = 'application/msword';
    case DOCUMENT_WORDX            = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
    case DOCUMENT_EXCEL            = 'application/vnd.ms-excel';
    case DOCUMENT_EXCELX           = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
    case DOCUMENT_POWERPOINT       = 'application/vnd.ms-powerpoint';
    case DOCUMENT_POWERPOINTX      = 'application/vnd.openxmlformats-officedocument.presentationml.presentation';
    case DOCUMENT_POWERPOINT_SLIDESHOW = 'application/vnd.openxmlformats-officedocument.presentationml.slideshow';
    case DOCUMENT_ODT              = 'application/vnd.oasis.opendocument.text';
    case DOCUMENT_ODS              = 'application/vnd.oasis.opendocument.spreadsheet';
    case DOCUMENT_ODP              = 'application/vnd.oasis.opendocument.presentation';
    case DOCUMENT_ODG              = 'application/vnd.oasis.opendocument.graphics';
    case DOCUMENT_ODC              = 'application/vnd.oasis.opendocument.chart';
    case DOCUMENT_ODF              = 'application/vnd.oasis.opendocument.formula';
    case DOCUMENT_ODI              = 'application/vnd.oasis.opendocument.image';
    case DOCUMENT_ODM              = 'application/vnd.oasis.opendocument.text-master';
    case DOCUMENT_ODT_WEB          = 'application/vnd.oasis.opendocument.text-web';
    case DOCUMENT_ODT_TEMPLATE     = 'application/vnd.oasis.opendocument.text-template';
    case DOCUMENT_ODS_TEMPLATE     = 'application/vnd.oasis.opendocument.spreadsheet-template';
    case DOCUMENT_ODP_TEMPLATE     = 'application/vnd.oasis.opendocument.presentation-template';
    case DOCUMENT_ODG_TEMPLATE     = 'application/vnd.oasis.opendocument.graphics-template';
    case DOCUMENT_ODC_TEMPLATE     = 'application/vnd.oasis.opendocument.chart-template';
    case DOCUMENT_ODF_TEMPLATE     = 'application/vnd.oasis.opendocument.formula-template';
    case DOCUMENT_ODI_TEMPLATE     = 'application/vnd.oasis.opendocument.image-template';
    case DOCUMENT_ODM_TEMPLATE     = 'application/vnd.oasis.opendocument.text-master-template';
    case DOCUMENT_ODT_WEB_TEMPLATE = 'application/vnd.oasis.opendocument.text-web-template';
    case DOCUMENT_TEXT_PLAIN = 'text/plain';
    case DOCUMENT_X_SUBRIP = 'application/x-subrip';
    case DOCUMENT_CSV = 'text/csv';

    // Archive MIME Types
    case ARCHIVE_ZIP              = 'application/zip';
    case ARCHIVE_RAR              = 'application/rar';
    case ARCHIVE_X_ZIP_COMPRESSED = 'application/x-zip-compressed';
    case ARCHIVE_X_RAR_COMPRESSED = 'application/x-rar-compressed';
    case ARCHIVE_X_TAR            = 'application/x-tar';
    case ARCHIVE_X_7Z_COMPRESSED  = 'application/x-7z-compressed';
    case ARCHIVE_X_BZIP           = 'application/x-bzip';
    case ARCHIVE_X_BZIP2          = 'application/x-bzip2';
    case ARCHIVE_X_GZIP           = 'application/x-gzip';
    case ARCHIVE_X_LZIP           = 'application/x-lzip';
    case ARCHIVE_X_LZMA           = 'application/x-lzma';
    case ARCHIVE_X_LZOP           = 'application/x-lzop';
    case ARCHIVE_X_XZ             = 'application/x-xz';
    case ARCHIVE_X_COMPRESS       = 'application/x-compress';
    case ARCHIVE_X_ACE            = 'application/x-ace';
    case ARCHIVE_X_ARC            = 'application/x-arc';
    case ARCHIVE_X_ARJ            = 'application/x-arj';
    case ARCHIVE_X_B1             = 'application/x-b1';
    case ARCHIVE_X_BAT            = 'application/x-bat';
    case ARCHIVE_X_CFS_COMPRESSED = 'application/x-cfs-compressed';
    case ARCHIVE_X_DAR            = 'application/x-dar';
    case ARCHIVE_X_DGC_COMPRESSED = 'application/x-dgc-compressed';
    case ARCHIVE_X_GCA_COMPRESSED = 'application/x-gca-compressed';
    case ARCHIVE_X_LZH            = 'application/x-lzh';
    case ARCHIVE_X_LZX            = 'application/x-lzx';
    case ARCHIVE_X_RAR            = 'application/x-rar';
    case ARCHIVE_X_STUFFIT        = 'application/x-stuffit';
    case ARCHIVE_X_STUFFITX       = 'application/x-stuffitx';
    case ARCHIVE_X_TARZ           = 'application/x-tarz';
    case ARCHIVE_X_TGZ            = 'application/x-tgz';
    case ARCHIVE_X_ZIP            = 'application/x-zip';
    case ARCHIVE_X_ZOO            = 'application/x-zoo';

    public static function getByCategory(string $category): array
    {
        $grouped = [];

        foreach (self::cases() as $case) {
            if (str($case->name)->startsWith(str($category)->upper()->value())) {
                $grouped[] = $case->value;
            }
        }

        return $grouped;
    }

    public static function getExtension(): array
    {
        return [
            'jpeg' => self::IMAGE_JPEG,
            'jpg'  => self::IMAGE_JPG,
            'png'  => self::IMAGE_PNG,
            'bmp'  => self::IMAGE_BMP,
            'tiff' => self::IMAGE_TIFF,
            'tif'  => self::IMAGE_TIF,
            'gif'  => self::IMAGE_GIF,
            'svg'  => self::IMAGE_SVG,
            'webp' => self::IMAGE_WEBP,
            'mp4'  => self::VIDEO_MP4,
            'mov'  => self::VIDEO_QUICKTIME,
            'avi'  => self::VIDEO_AVI,
            'wmv'  => self::VIDEO_WMV,
            'flv'  => self::VIDEO_FLV,
            'webm' => self::VIDEO_WEBM,
            '3gp'  => self::VIDEO_3GPP,
            '3g2'  => self::VIDEO_3GPP2,
            'ogg'  => self::VIDEO_OGG,
            'mpeg' => self::VIDEO_MPEG,
            'mkv'  => self::VIDEO_MKV,
            'asf'  => self::VIDEO_ASF,
            'm4v'  => self::VIDEO_M4V,
            'mp3'  => self::AUDIO_MP3,
            'wav'  => self::AUDIO_WAV,
            'aac'  => self::AUDIO_X_AAC,
            'm4a'  => self::AUDIO_X_M4A,
            'wma'  => self::AUDIO_X_MS_WMA,
            'pdf'  => self::DOCUMENT_PDF,
            'doc'  => self::DOCUMENT_WORD,
            'docx' => self::DOCUMENT_WORDX,
            'xls'  => self::DOCUMENT_EXCEL,
            'xlsx' => self::DOCUMENT_EXCELX,
            'ppt'  => self::DOCUMENT_POWERPOINT,
            'pptx' => self::DOCUMENT_POWERPOINTX,
            'odt'  => self::DOCUMENT_ODT,
            'ods'  => self::DOCUMENT_ODS,
            'odp'  => self::DOCUMENT_ODP,
            'odg'  => self::DOCUMENT_ODG,
            'odc'  => self::DOCUMENT_ODC,
            'odf'  => self::DOCUMENT_ODF,
            'odi'  => self::DOCUMENT_ODI,
            'odm'  => self::DOCUMENT_ODM,
            'oth'  => self::DOCUMENT_ODT_WEB, // اکستنشن برای OpenDocument Text Web
            //            'oth' => self::DOCUMENT_ODT_WEB_TEMPLATE,
            'ott'   => self::DOCUMENT_ODT_TEMPLATE,
            'ots'   => self::DOCUMENT_ODS_TEMPLATE,
            'otp'   => self::DOCUMENT_ODP_TEMPLATE,
            'otg'   => self::DOCUMENT_ODG_TEMPLATE,
            'otc'   => self::DOCUMENT_ODC_TEMPLATE,
            'otf'   => self::DOCUMENT_ODF_TEMPLATE,
            'oti'   => self::DOCUMENT_ODI_TEMPLATE,
            'otm'   => self::DOCUMENT_ODM_TEMPLATE,
            'zip'   => self::ARCHIVE_ZIP,
            'rar'   => self::ARCHIVE_RAR,
            'tar'   => self::ARCHIVE_X_TAR,
            '7z'    => self::ARCHIVE_X_7Z_COMPRESSED,
            'bz'    => self::ARCHIVE_X_BZIP,
            'bz2'   => self::ARCHIVE_X_BZIP2,
            'gz'    => self::ARCHIVE_X_GZIP,
            'lz'    => self::ARCHIVE_X_LZIP,
            'lzma'  => self::ARCHIVE_X_LZMA,
            'lzo'   => self::ARCHIVE_X_LZOP,
            'xz'    => self::ARCHIVE_X_XZ,
            'Z'     => self::ARCHIVE_X_COMPRESS,
            'ace'   => self::ARCHIVE_X_ACE,
            'arc'   => self::ARCHIVE_X_ARC,
            'arj'   => self::ARCHIVE_X_ARJ,
            'b1'    => self::ARCHIVE_X_B1,
            'bat'   => self::ARCHIVE_X_BAT,
            'cfs'   => self::ARCHIVE_X_CFS_COMPRESSED,
            'dar'   => self::ARCHIVE_X_DAR,
            'dgc'   => self::ARCHIVE_X_DGC_COMPRESSED,
            'gca'   => self::ARCHIVE_X_GCA_COMPRESSED,
            'lzh'   => self::ARCHIVE_X_LZH,
            'lzx'   => self::ARCHIVE_X_LZX,
            'sit'   => self::ARCHIVE_X_STUFFIT,
            'sitx'  => self::ARCHIVE_X_STUFFITX,
            'tar.z' => self::ARCHIVE_X_TARZ,
            'tgz'   => self::ARCHIVE_X_TGZ,
            'zoo'   => self::ARCHIVE_X_ZOO,
        ];
    }

    public static function getMimeTypeByExtension(array $extensions): array
    {
        $extToMimeTypeMap = self::getExtension();
        $extensions       = array_filter($extensions);
        if (empty($extensions)) {
            return [];
        }

        $mimeTypes = [];

        foreach ($extensions as $extension) {
            $extension = strtolower($extension);
            if (isset($extToMimeTypeMap[$extension])) {
                $mimeTypes[] = $extToMimeTypeMap[$extension]->value;
            }
        }

        return array_unique($mimeTypes);
    }
}
