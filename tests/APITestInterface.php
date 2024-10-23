<?php
namespace Tests;

interface APITestInterface
{
    public function ArrangeData(): self;

    /**
     * Tests the API endpoint for successful execution with valid input.
     * This typically involves sending a valid request and checking for a 2xx success status code.
     * It might also involve asserting specific values in the response body.
     *
     * @return void
     * @throws \Exception If the test fails.  Use specific exception types for better error reporting.
     */
    public function testHappyCases(): self;


    /**
     * Tests the API endpoint's handling of invalid input.
     * This involves sending requests with various invalid data and verifying the appropriate error responses (e.g., 4xx status codes).
     *
     * @return void
     * @throws \Exception If the test fails.
     */
    public function testInvalidInput(): self;

    /**
     * Tests the API endpoint's authentication and authorization mechanisms.
     * This might involve testing access with different user roles or testing responses when authentication fails.
     *
     * @return void
     * @throws \Exception If the test fails.
     */
    public function testAuthentication(): self;


    /**
     * Tests edge cases and boundary conditions for the API endpoint.
     * For example, testing with very large or very small input values, empty inputs, or special characters.
     *
     * @return void
     * @throws \Exception If the test fails.
     */
    public function testEdgeCases(): self;


    /**
     * Tests the performance of the API endpoint.
     * This might involve measuring response times or resource usage.  While not strictly part of functional testing,
     *  performance testing is often crucial for APIs.
     *
     * @return void
     * @throws \Exception If the test fails.
     */
    public function testPerformance(): self;

    /**
     * Method to test the security aspects of the API.
     *
     * @return void
     */
    public function testSecurity(): self;
}
