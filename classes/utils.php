<?php

class Utils
{
    public static function getProjectFilePath()
    {
        // Build the base URL for redirects using the current request details.
        $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
        $host = $_SERVER["HTTP_HOST"] ?? "localhost";
        $directory = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));

        if ($directory === "." || $directory === "/") {
            $directory = "";
        }

        return $scheme . "://" . $host . rtrim($directory, "/");
    }

    /**
        * Check a list of POST fields and return true if any required value is missing.
     */
    public static function postValuesAreEmpty($arrayOfKeys)
    {
        foreach ($arrayOfKeys as $key) {
            if (!isset($_POST[$key]) || empty($_POST[$key])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Escape text before showing it on the page so HTML and JavaScript are treated as plain text.
     */
    public static function escape($input)
    {
        return trim(htmlspecialchars($input));
    }

    // Return the text after the last dot in a filename.
    public static function getFileExtension($filename)
    {
        // Split the filename and keep only the last section.
        $parts = explode(".", $filename);

        return end($parts);
    }
}