<?php

class Connection
{
    /**
     * Create a PDO connection that the rest of the app can reuse for database work.
     */
    public static function create()
    {
        // Load the database settings used to create the PDO connection.
        require "includes/credentials.php";

        try {
            $server = $credentials["server"];
            $dbName = $credentials["dbName"];

            // Connect to the configured MySQL database.
            $conn = new PDO(
                "mysql:host=$server;dbname=$dbName;",
                $credentials["user"],
                $credentials["pass"]
            );

            // Make database errors visible instead of failing silently.
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Stop the request if the database connection cannot be created.
            exit("Error: " . $e->getMessage());
        }

        return $conn;
    }
}