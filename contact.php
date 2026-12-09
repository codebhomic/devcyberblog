<?php
session_start();
require_once 'includes/helper.php';
require_once 'includes/db_connect.php';
// Set page title
$page_title = "About Us";

ob_start();
?>
<section class="bg-white dark:bg-gray-900 py-12 px-4">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
    

    <!-- Official Contact Info -->
    <div class="w-full space-y-6">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Get in Touch</h2>
      <p class="text-gray-600 dark:text-gray-300">
        We'd love to hear from you! Fill out the form or reach us directly using the information below.
      </p>

      <div class="space-y-4">
        <div class="flex items-start gap-3">
          <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 4.5L21.75 19.5M21.75 4.5L2.25 19.5" />
          </svg>
          <div>
            <p class="text-gray-800 dark:text-white font-medium">Email</p>
            <p class="text-gray-600 dark:text-gray-300"><?= SITE_EMAIL?></p>
          </div>
        </div>
      <!-- 
        <div class="flex items-start gap-3">
          <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 4.5l19.5 0M2.25 12l19.5 0M2.25 19.5l19.5 0" />
          </svg>
          <div>
            <p class="text-gray-800 dark:text-white font-medium">Phone</p>
            <p class="text-gray-600 dark:text-gray-300">+91 98765 43210</p>
          </div>
        </div> -->

        <!-- <div class="flex items-start gap-3">
          <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 12.414A4 4 0 1116 9.828l4.243 4.243a6 6 0 01-2.586 2.586z" />
          </svg>
          <div>
            <p class="text-gray-800 dark:text-white font-medium">Address</p>
            <p class="text-gray-600 dark:text-gray-300">123 Dev Street, Cyber City, India</p>
          </div>
        </div> -->
      </div>

    </div>
    <!-- Google Form Iframe -->
    <div class="w-full dark:text-white">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Contact Form</h2>
      <p class="leading-relaxed mb-5 text-gray-600 dark:text-white">Post-ironic portland shabby chic echo park, banjo fashion axe</p>
      <div class="relative mb-4">
        <label for="name" class="leading-7 dark:text-white text-sm text-gray-600">Name</label>
        <input type="text" id="name" name="name" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
      </div>
      <div class="relative mb-4">
        <label for="email" class="leading-7 dark:text-white text-sm text-gray-600">Email</label>
        <input type="email" id="email" name="email" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
      </div>
      <div class="relative mb-4">
        <label for="message" class="leading-7 dark:text-white text-sm text-gray-600">Message</label>
        <textarea id="message" name="message" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 h-32 text-base outline-none text-gray-700 py-1 px-3 resize-none leading-6 transition-colors duration-200 ease-in-out"></textarea>
      </div>
      <button class="text-white bg-indigo-500 border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded text-lg">Submit</button>
      <!-- <iframe 
        src="https://docs.google.com/forms/d/e/1FAIpQLSf7otyTkDbWu88eDvydmfZxFULWMsbUiqHwkrgdmfOYLBngiA/viewform?embedded=true" 
        width="100%" 
        height="1120" 
        frameborder="0" 
        marginheight="0" 
        marginwidth="0"
        class="w-full rounded-lg border dark:border-gray-700">
        Loading…
      </iframe> -->
    </div>
  </div>
</section>

<?php
// Get the buffered content
$content = ob_get_clean();

// Include the layout
include 'includes/base_layout.php';
?>