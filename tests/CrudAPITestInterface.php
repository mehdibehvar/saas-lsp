<?php
namespace Tests;

abstract class CrudAPITestInterface
{
    /**
     * Test creating a new record.
     *
     * @return void
     */
    public function testCreaterecord(APITestInterface $testCase)
    {
        $testCase->testHappyCases()
            ->testInvalidInput()
            ->testAuthentication()
            ->testEdgeCases()
            ->testPerformance()
            ->testSecurity();
    }

    /**
     * Test fetching a record.
     *
     * @return void
     */
    public function testFetchrecord(APITestInterface $testCase)
    {
        $testCase->testHappyCases()
            ->testInvalidInput()
            ->testAuthentication()
            ->testEdgeCases()
            ->testPerformance()
            ->testSecurity();
    }

    /**
     * Test updating a record.
     *
     * @return void
     */
    public function testUpdaterecord(APITestInterface $testCase)
    {
        $testCase->testHappyCases()
            ->testInvalidInput()
            ->testAuthentication()
            ->testEdgeCases()
            ->testPerformance()
            ->testSecurity();
    }

    /**
     * Test deleting a record.
     *
     * @return void
     */
    public function testDeleterecord(APITestInterface $testCase)
    {
        $testCase->testHappyCases()
            ->testInvalidInput()
            ->testAuthentication()
            ->testEdgeCases()
            ->testPerformance()
            ->testSecurity();
    }

    /**
     * Test handling invalid input.
     *
     * @return void
     */
    public function testCreaterecordWithInvalidData(APITestInterface $testCase)
    {
        $testCase->testHappyCases()
            ->testInvalidInput()
            ->testAuthentication()
            ->testEdgeCases()
            ->testPerformance()
            ->testSecurity();
    }
}
