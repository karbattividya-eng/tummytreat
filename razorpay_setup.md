# Razorpay Integration Setup Guide for TummyTreat

This guide explains how to set up and configure the Razorpay payment gateway integration for TummyTreat food delivery application.

## Razorpay Credentials

The following Razorpay API credentials have been used in this integration:

- **Key ID:** `rzp_test_TpvzlvEgINGWPh`
- **Key Secret:** `uq0NuRxmQNZCr2k7KfW12tSR`

These are test credentials and should be replaced with your actual production credentials when deploying to a live environment.

## Database Setup

Before using the Razorpay integration, you need to run the database setup script that creates the necessary database tables:

1. Navigate to the application root directory
2. Execute `setup_payment_tables.php` in your browser or via command line

This script will:
- Add payment-related columns to the `orders` table
- Create a `payment_logs` table for recording payment transactions
- Create a `razorpay_webhook_events` table for handling Razorpay webhooks

## Files Overview

The following files have been added or modified for Razorpay integration:

1. **payment.php**
   - Displays payment options and handles Razorpay payment initiation
   - Processes the order after payment completion

2. **process_order.php**
   - Updated to handle Razorpay payment data
   - Added payment verification capabilities

3. **setup_payment_tables.php**
   - Creates necessary database tables for payment processing

4. **razorpay_webhook.php**
   - Handles Razorpay webhook events for payment verification
   - Verifies webhook signatures and updates order status

5. **order.php**
   - Updated to include Razorpay payment option
   - Modified form submission to redirect to payment.php

6. **order_confirmation.php**
   - Updated to display payment status and payment ID

## Razorpay Dashboard Setup

To complete the setup, you need to configure your Razorpay dashboard:

1. **Log in to Razorpay Dashboard**
   - Go to https://dashboard.razorpay.com/
   - Sign in with your credentials

2. **Configure Webhook**
   - Navigate to Settings > Webhooks
   - Add a new webhook with the URL: `https://your-domain.com/razorpay_webhook.php`
   - Set the webhook secret as `TummyTreatWebhookSecret123`
   - Select events: `payment.authorized`, `payment.captured`, `payment.failed`

3. **Configure Test Mode**
   - For testing, keep the dashboard in test mode
   - For production, switch to live mode when ready

## Testing the Integration

You can test the Razorpay integration using these steps:

1. Place an order and select "Razorpay" as the payment method
2. You'll be redirected to the payment page
3. Use Razorpay test cards for payment:
   - Successful payment: Card number `4111 1111 1111 1111`
   - CVV: Any 3 digits
   - Expiry: Any future date
   - OTP: `123456`

## Troubleshooting

If you encounter issues with Razorpay integration:

1. **Check the following:**
   - Verify that all database tables are correctly set up
   - Ensure Razorpay API credentials are correctly configured
   - Verify webhook setup in Razorpay dashboard

2. **Common Issues:**
   - If payments are not being processed, check the PHP error logs
   - If webhooks are not being received, verify the webhook URL is publicly accessible
   - If order status is not updating, check the database connection in `razorpay_webhook.php`

## Security Considerations

For security purposes:

1. Always use HTTPS in production
2. Keep your Key Secret secure and never expose it in client-side code
3. Always verify webhook signatures
4. Implement proper error handling and logging
5. Change the webhook secret to a strong, unique value

## Production Deployment

When moving to production:

1. Replace test API keys with production keys
2. Update webhook URL to your production domain
3. Enable HTTPS on your server
4. Set proper file permissions
5. Implement additional security measures
6. Test thoroughly before going live 