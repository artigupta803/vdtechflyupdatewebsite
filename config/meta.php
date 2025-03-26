<?php

$website_url = "https://www.vdtechworld.com"; // अपनी वेबसाइट का लोकल URL
$url = $_SERVER['REQUEST_URI']; // Current Page URL


$website_name = "vdtechworld";
$website_url = "https://www.vdtechworld.com";
$contact_email = "support@vdtechworld.com";
$contact_phone = "+91 123456789";
$website_address="New Delhi, India";


// Define Meta Tags Dynamically
switch ($url) {
    case '/vdtechworld/index.php':
        $title = 'VDTechWorld - Best IT & Travel Solutions';
        $description = 'VDTechWorld provides top-notch IT solutions and travel portal services.';
        $keyword = 'IT solutions, travel portal, web development';
        $author = 'VDTechWorld';
        $canonical_tag = $website_url . '/';
       
        break;

    case '/vdtechworld/about.php':

        $title = 'About Us - VDTechWorld';
        $description = 'Learn more about VDTechWorld and our mission.';
        $keyword = 'about VDTechWorld, company details';
        $author = 'VDTechWorld';
        $canonical_tag = $website_url . '/about.php';
        break;

    case '/vdtechworld/product.php':
        $title = 'Our Products - VDTechWorld';
        $description = 'Explore our wide range of innovative products.';
        $keyword = 'products, software solutions, travel products';
        $author = 'VDTechWorld';
        $canonical_tag = $website_url . '/product.php';
        break;

    case '/vdtechworld/contact.php':
        $title = 'Contact Us - VDTechWorld';
        $description = 'Get in touch with VDTechWorld for IT and travel solutions.';
        $keyword = 'contact VDTechWorld, support, customer service';
        $author = 'VDTechWorld';
        $canonical_tag = $website_url . '/contact.php';
        break;
        
    case '/vdtechworld/travel-portal.php':
            $title = 'VD  Techno World\'s Travel Portal - VDTechWorld';
            $description = 'Explore the best travel solutions with VDTechWorld\'s Travel Portal.';
            $keyword = 'VDTechWorld travel, travel portal, best travel API, online booking';
            $author = 'VDTechWorld';
            $canonical_tag = $website_url . '/travel-portal.php';
            break;

    case '/vdtechworld/b2b-travel-booking.php':
                $title = 'B2B Travel Booking - VDTechWorld';
                $description = 'Find the best B2B travel booking solutions with VDTechWorld. Get access to top travel APIs and seamless integration.';
                $keyword = 'B2B travel booking, travel API, business travel solutions, online travel portal';
                $author = 'VDTechWorld';
                $canonical_tag = $website_url . '/b2b-travel-booking.php';
                break;
            
    case '/vdtechworld/global-distribution-system-amadeus-galileo-sabre-travelport.php':
                $title = 'Global Distribution Systems - Amadeus, Galileo, Sabre, Travelport | VDTechWorld';
                $description = 'Explore top Global Distribution Systems (GDS) like Amadeus, Galileo, Sabre, and Travelport with VDTechWorld for seamless travel bookings.';
                $keyword = 'Amadeus GDS, Galileo GDS, Sabre GDS, Travelport GDS, online travel booking system';
                $author = 'VDTechWorld';
                $canonical_tag = $website_url . '/global-distribution-system-amadeus-galileo-sabre-travelport.php';
                break;
            
                case '/vdtechworld/cruise-booking-system.php':
                    $title = 'Cruise Booking System - VDTechWorld';
                    $description = 'Explore the best cruise booking system with VDTechWorld for seamless online cruise reservations.';
                    $keyword = 'cruise booking, online cruise reservation, cruise travel solutions';
                    $author = 'VDTechWorld';
                    $canonical_tag = $website_url . '/cruise-booking-system.php';
                    break;

                    case '/vdtechworld/airline-reservation-software.php':
                        $title = 'Airline Reservation Software - VDTechWorld';
                        $description = 'Get the best airline reservation software with advanced features and seamless booking integration.';
                        $keyword = 'airline reservation software, flight booking system, airline ticketing';
                        $author = 'VDTechWorld';
                        $canonical_tag = $website_url . '/airline-reservation-software.php';
                        break;
                        case '/vdtechworld/travel-agency-software.php':
                            $title = 'Travel Agency Software - VDTechWorld';
                            $description = 'Optimize your travel business with VDTechWorld’s powerful travel agency software for online bookings.';
                            $keyword = 'travel agency software, travel business solutions, online booking software';
                            $author = 'VDTechWorld';
                            $canonical_tag = $website_url . '/travel-agency-software.php';
                            break;

        case "/vdtechworld/best-travel-API.php":
            $title = "Best Travel API - VDTechWorld";
            $description = "Get the best travel API solutions for seamless flight, hotel, and car booking integrations.";
            $keyword = "travel API, flight API, hotel booking API, car rental API";
            $author = 'VDTechWorld';
            $canonical_tag = $website_url . "/best-travel-API.php";
            break;

            
                case '/vdtechworld/terms-use.php':  // Terms & Conditions Page
                    $title = 'Terms of Use - VDTechWorld';
                    $description = 'Read the terms and conditions of VDTechWorld before using our services.';
                    $keyword = 'terms of use, VDTechWorld policies, service agreement';
                    $author = 'VDTechWorld';
                    $canonical_tag = $website_url . '/terms-use.php';
                    break;

                    case '/vdtechworld/policy.php':  // Policy Page
                        $title = 'Privacy Policy - VDTechWorld';
                        $description = 'Read the privacy policy of VDTechWorld to understand how we collect, use, and protect your personal data.';
                        $keyword = 'privacy policy, data protection, user privacy, VDTechWorld policy';
                        $author = 'VDTechWorld';
                        $canonical_tag = $website_url . '/policy.php';
                        break;

        

    default:
        $title = 'VDTechWorld';
        $description = 'Welcome to VDTechWorld';
        $keyword = 'IT services, best tech solutions';
        $author = 'VDTechWorld';
        $canonical_tag = $website_url . $url;
}
?>
