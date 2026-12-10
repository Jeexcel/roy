<?php

namespace App\Services;

use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\RunReportRequest;
use Google\Analytics\Data\V1beta\DateRange;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\Metric;
use Exception;
use Illuminate\Support\Facades\Log; // Import the Log facade

class GoogleAnalyticsService
{
    protected $analytics;

    public function __construct()
    {
        $this->analytics = new BetaAnalyticsDataClient([
            'credentials' => storage_path('app/analytics/analytics-456211-d5bc3b20734d.json'), // Ensure this path is correct
        ]);
    }

    public function getVisitors()
    {
        $user = auth()->user();
        $propertyId = $user->google_analytics_property_id; // Fetch Property ID from the user
    
        if (!$propertyId) {
            throw new \Exception('Google Analytics Property ID is not set.');
        }
    
        try {
            // Create the request using the fluent interface
            $request = (new RunReportRequest())
                ->setProperty('properties/' . $propertyId)
                ->setDateRanges([
                    new DateRange([
                        'start_date' => '28daysAgo', // You can adjust this to specific dates if needed
                        'end_date' => 'today',
                    ]),
                ])
                ->setDimensions([
                    new Dimension(['name' => 'date']), // Change 'country' to 'date' for your original requirement
                ])
                ->setMetrics([
                    new Metric(['name' => 'activeUsers']),
                ]);
    
            // Running the report
            $response = $this->analytics->runReport($request);
            $rows = $response->getRows();
    
            // Initialize visitor data
            $visitorData = [
                'total' => 0,
                'unique' => 0,
                'returning' => 0,
                'daily' => [],
            ];
    
            // Process the response rows
            foreach ($rows as $row) {
                $date = $row->getDimensionValues()[0]->getValue();
                $activeUsers = (int) $row->getMetricValues()[0]->getValue();
    
                // Store daily active users
                $visitorData['daily'][$date] = $activeUsers;
    
                // Aggregate total active users
                $visitorData['total'] += $activeUsers;
            }
    
            // Log the retrieved visitor data
            Log::info('Visitor data retrieved:', $visitorData);
    
            return $visitorData;
    
        } catch (Exception $e) {
            // Log the error using Laravel's Log facade
            error_log('Error fetching visitors: ' . $e->getMessage());
            Log::error('Error fetching visitors: ' . $e->getMessage(), [
                'propertyId' => $propertyId,
                'exception' => [
                    'message' => $e->getMessage(),
                    'code' => $e->getCode(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ],
            ]);
            return [
                'total' => 0,
                'unique' => 0,
                'returning' => 0,
                'daily' => [],
            ];
        }
    }
}
        
        
