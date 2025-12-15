<?php
// API Configuration for Plagiarism Detection
// Copy this file to api_config.php and fill in your API keys

// OpenAI API Key (from https://platform.openai.com/api-keys)
// Paid service, more accurate results
define('OPENAI_API_KEY', 'sk-your-openai-api-key-here');

// Google Gemini API Key (from https://makersuite.google.com/app/apikey)
// Free tier available with limitations
define('GEMINI_API_KEY', 'AIza-your-gemini-api-key-here');

// Default API provider: 'gemini' or 'openai'
define('DEFAULT_API_PROVIDER', 'gemini');

// NOTE: You can also configure these settings through the web interface
// at http://your-domain/api-config.php instead of editing this file manually
?>
