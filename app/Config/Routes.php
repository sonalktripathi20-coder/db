<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('/admin', 'Home::login');
$routes->get('/logout', 'Home::logout');
$routes->get('/dashboard', 'Home::dashboard');
$routes->get('/changepassword','Home::changepassword');
$routes->post('/changepass','Home::changepass');

// routes for Companies
$routes->get('/companies','Companies::index');
$routes->get('/addcompanies','Companies::addcompanies');
$routes->post('/insertcompanies','Companies::insertcompanies');
$routes->get('/editcompanies/(:any)', 'Companies::editcompanies/$1');
$routes->post('/updatecompanies/(:any)','Companies::updatecompanies/$1');
$routes->get('/trashcompanies','Companies::trashcompanies');

// routes for Services
$routes->get('/services','Services::index');
$routes->get('/addservices','Services::addservices');
$routes->post('/insertservices','Services::insertservices');
$routes->get('/editservices/(:any)', 'Services::editservices/$1');
$routes->post('/updateservices/(:any)','Services::updateservices/$1');
$routes->get('/trashservices','Services::trashservices');

// routes for Exhibition
$routes->get('/exhibition','Exhibition::index');
$routes->get('/addexhibition','Exhibition::addexhibition');
$routes->post('/insertexhibition','Exhibition::insertexhibition');
$routes->get('/editexhibition/(:any)', 'Exhibition::editexhibition/$1');
$routes->post('/updateexhibition/(:any)','Exhibition::updateexhibition/$1');
$routes->get('/trashexhibition','Exhibition::trashexhibition');

// routes for Guest Login 
$routes->get('/guests','Guest::index');
$routes->get('/addguestlogin','Guest::addguestlogin');
$routes->post('/insertguestlogin','Guest::insertguestlogin');
$routes->get('/editguestlogin/(:any)', 'Guest::editguestlogin/$1');
$routes->post('/updateguestlogin/(:any)','Guest::updateguestlogin/$1');
$routes->get('/trashguestlogin','Guest::trashguestlogin');
$routes->get('/changepasswordguestlogin/(:any)', 'Guest::changepasswordguestlogin/$1');
$routes->post('/updatepasswordguest/(:any)','Guest::updatepasswordguest/$1');

// routes for BusinessCategory
$routes->get('/businesscategory','BusinessCategory::index');
$routes->get('/addbusinesscategory','BusinessCategory::addbusinesscategory');
$routes->post('/insertbusinesscategory','BusinessCategory::insertbusinesscategory');
$routes->get('/editbusinesscategory/(:any)', 'BusinessCategory::editbusinesscategory/$1');
$routes->post('/updatebusinesscategory/(:any)','BusinessCategory::updatebusinesscategory/$1');
$routes->get('/trashbusinesscategory','BusinessCategory::trashbusinesscategory');

// routes for visitor
$routes->get('/visitor','Visitor::index');
$routes->get('/viewvisitors/(:any)','Visitor::viewvisitors/$1');
$routes->get('/addvisitor/(:any)','Visitor::addvisitor/$1');
$routes->post('/insertvisitor/(:any)','Visitor::insertvisitor/$1');
$routes->get('/editvisitor/(:any)', 'Visitor::editvisitor/$1');
$routes->post('/updatevisitor/(:any)','Visitor::updatevisitor/$1');
$routes->get('/trashvisitor/(:any)','Visitor::trashvisitor/$1');
$routes->match(['get','post'],'/checkduplicate/(:any)','Visitor::checkduplicate/$1');

// Public Self-Service Stall QR Check-In
$routes->get('/checkin/(:num)','Checkin::index/$1');
$routes->post('/checkin/(:num)','Checkin::submit/$1');

// Public Third-Party Visitor QR Check-In (No Login Required)
$routes->get('/branchvisitor','BranchVisitor::index');
$routes->post('/branchvisitor','BranchVisitor::submit');
$routes->get('/branchvisitor/(:num)','BranchVisitor::index/$1');
$routes->post('/branchvisitor/(:num)','BranchVisitor::submit/$1');
$routes->get('/branchcheckin/(:num)','BranchVisitor::index/$1');
$routes->post('/branchcheckin/(:num)','BranchVisitor::submit/$1');

// routes for InquirySource
$routes->get('/inquirysource','Inquirysource::index');
$routes->get('/addinquirysource','Inquirysource::addinquirysource');
$routes->post('/insertsource','Inquirysource::insertsource');
$routes->get('/editinquirysource/(:any)', 'Inquirysource::editinquirysource/$1');
$routes->post('/updatesource/(:any)','Inquirysource::updatesource/$1');
$routes->get('/trashinquirysource','Inquirysource::trashinquirysource');

// routes for InquiryJourney
$routes->get('/inquiryjourney','Inquiryjourney::index');
$routes->get('/addinquiryjourney','Inquiryjourney::addinquiryjourney');
$routes->post('/insertjourney','Inquiryjourney::insertjourney');
$routes->get('/editinquiryjourney/(:any)', 'Inquiryjourney::editinquiryjourney/$1');
$routes->post('/updatejourney/(:any)','Inquiryjourney::updatejourney/$1');
$routes->get('/trashinquiryjourney','Inquiryjourney::trashinquiryjourney');

//Inquiry
$routes->get('/inquiry','Inquiry::index');
$routes->get('/addinquiry','Inquiry::addinquiry');
$routes->post('/insertinquiry','Inquiry::insertinquiry');
$routes->get('/editinquiry/(:any)','Inquiry::editinquiry/$1');
$routes->post('/updateinquiry/(:any)','Inquiry::updateinquiry/$1');
$routes->get('/trashinquiry','Inquiry::trashinquiry');

$routes->get('/inquiryjourney/(:any)','Inquiry::inquiryjourney/$1');
$routes->get('/viewinquirystatus/(:any)','Inquiry::viewinquirystatus/$1');
$routes->post('/insertinquirystatus/(:any)','Inquiry::insertinquirystatus/$1');

//routes Guest Login
$routes->get('/guestlogin','Guestlogin::index');
$routes->post('/loginguest','Guestlogin::loginguest');
$routes->get('/guestdashboard','Guestlogin::guestdashboard');
$routes->get('/guestlogout','Guestlogin::guestlogout');
$routes->get('/guestexhibitions','Guestlogin::guestexhibitions');
$routes->get('/guestvisitors/(:any)','Guestlogin::guestvisitors/$1');
$routes->get('/addguestvisitor/(:any)','Guestlogin::addguestvisitor/$1');
$routes->post('/insertguestvisitor/(:any)','Guestlogin::insertguestvisitor/$1');

// Staff Portal (Individual Staff Member Login to Add Visitors, View Appointments & Tasks)
$routes->get('/stafflogin','StaffPortal::index');
$routes->post('/stafflogin/auth','StaffPortal::authenticate');
$routes->get('/stafflogout','StaffPortal::logout');
$routes->get('/staffdashboard','StaffPortal::dashboard');
$routes->get('/staffvisitors','StaffPortal::visitors');
$routes->post('/staffvisitors/save','StaffPortal::saveVisitor');
$routes->get('/staffexhibitions','StaffPortal::exhibitions');
$routes->get('/staffexhibitions/status/(:num)/(:alpha)','StaffPortal::markExhibitionAttendance/$1/$2');
$routes->get('/staffaddvisitor/(:num)','StaffPortal::addExhibitionVisitor/$1');
$routes->post('/staffinsertvisitor/(:num)','StaffPortal::insertExhibitionVisitor/$1');
$routes->get('/staffviewvisitors/(:num)','StaffPortal::viewExhibitionVisitors/$1');
$routes->get('/staffappointments','StaffPortal::appointments');
$routes->get('/staffappointments/status/(:num)/(:alpha)','StaffPortal::setAppointmentStatus/$1/$2');
$routes->get('/stafftasks','StaffPortal::tasks');
$routes->get('/stafftasks/status/(:num)/(:alpha)','StaffPortal::setTaskStatus/$1/$2');
$routes->get('/stafffollowups','StaffPortal::followups');

//report
$routes->get('/exhibitionsreport','Reports::exhibitionsreport');
$routes->get('/viewvisitorsreport/(:any)','Reports::viewvisitorsreport/$1');
$routes->get('/inquiryreport/(:any)/(:any)/(:any)','Reports::inquiryreport/$1/$2/$3');

// Office Visits, CRM Staff, Branches, Appointments (Google Calendar), Tasks & Follow-Ups
$routes->get('/visitorqr','Office::visitorQr');
$routes->get('/branches','Office::branches');
$routes->post('/branches/save','Office::saveBranch');
$routes->get('/branches/toggle/(:num)','Office::toggleBranch/$1');

$routes->get('/staff','Office::staff');
$routes->post('/staff/save','Office::saveStaff');
$routes->get('/staff/toggle/(:num)','Office::toggleStaff/$1');

$routes->get('/officevisits','Office::visits');
$routes->post('/officevisits/save','Office::saveVisit');

$routes->get('/appointments','Office::appointments');
$routes->post('/appointments/save','Office::saveAppointment');
$routes->get('/appointments/status/(:num)/(:alpha)','Office::setAppointmentStatus/$1/$2');
$routes->post('/appointments/reminded/(:num)','Office::markAppointmentReminded/$1');
$routes->get('/appointments/ics/(:num)','Office::appointmentIcs/$1');

$routes->get('/tasks','Office::tasks');
$routes->post('/tasks/save','Office::saveTask');
$routes->get('/tasks/status/(:num)/(:alpha)','Office::setTaskStatus/$1/$2');
$routes->post('/tasks/reminded/(:num)','Office::markTaskReminded/$1');

$routes->get('/followups','Office::followups');
$routes->get('/exhibitionstaff','Office::exhibitionStaff');
$routes->post('/exhibitionstaff/save','Office::saveExhibitionStaff');
$routes->get('/exhibitionstaff/status/(:num)/(:alpha)','Office::setExhibitionStaffStatus/$1/$2');
$routes->get('/exhibitionstaff/delete/(:num)','Office::deleteExhibitionStaff/$1');

