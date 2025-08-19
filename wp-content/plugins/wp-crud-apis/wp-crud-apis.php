<?php
/**
 * Plugin Name: WP CRUD APIs
 * Description: This is custom plugin for CRUD Operation related to students table.
 * Version: 1.0
 * Author: Oeub Rochom
 */

if (!defined("WPINC")) exit;

// Activation Hook
register_activation_hook(__FILE__, "wpcp_create_students_table");
function wpcp_create_students_table(){
    global $wpdb;
    $tableName = $wpdb->prefix . "students";
    $sqlQuery = "CREATE TABLE $tableName (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `email` varchar(255) NOT NULL,
        `phone_no` varchar(30) NOT NULL,
        PRIMARY KEY (`id`)
    )";
    include_once ABSPATH . "wp-admin/includes/upgrade.php";
    dbDelta($sqlQuery);
}

// Deactivation Hook
register_deactivation_hook(__FILE__, "wpcp_drop_students_table");
function wpcp_drop_students_table(){
    global $wpdb;
    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}students");
}

// REST API Route
add_action("rest_api_init", function(){

    //Get all students
    register_rest_route("students/v1", "/student", [
        "methods"  => "GET",
        "callback" => "wp_handle_student_list",
        "permission_callback" => "__return_true" 
    ]);

    //Create Student API - POST (name, email, phone_no)-> id-URL
    register_rest_route("students/v1", "student", [
        "methods" => "POST",
        "callback" => "wp_handle_create_student",
        "args"=>[
            "name" => [
                "type" => "string",
                "required" => true
            ],
            "email" => [
                "type" => "string",
                "required" => true
            ],
            "phone_no" => [
                "type" => "string",
                "required" => false
            ]
        ]
    ]);

    // Update Student API - Put (name, email, phone_no)
    register_rest_route("students/v1", "student/(?P<id>\d+)", [
        "methods" => "PUT",
        "callback" => "wp_handle_update_student",
        "args" => [
            "name",
            "email",
            "phone_no"
        ]
    ]);

    //Delete Student API - DELET -> id -> URL - D
    register_rest_route("students/v1", "student/(?P<id>\d+)", [
        "methods" => "DELETE",
        "callback" => "wp_handle_student_delete"
    ]);
});

// ===Callback function===

// List Data
function wp_handle_student_list(){
    global $wpdb;
    $tableName = $wpdb->prefix . "students";
    $students = $wpdb->get_results("SELECT * FROM {$tableName}", ARRAY_A);

    return rest_ensure_response([
        "status" => true,
        "message" => "List Student API",
        "Data" => $students
    ]);
}

// Create Data
function wp_handle_create_student($request){

    global $wpdb;
    $tableName = $wpdb->prefix . "students";
    
    $name = $request->get_param("name");
    $email = $request->get_param("email");
    $phone = $request->get_param("phone_no");

    $wpdb->insert($tableName, [
        "name" => $name,
        "email" => $email,
        "phone_no" => $phone
    ]);

    return rest_ensure_response([
        "status" => true,
        "message" => "Student saved successfully"
    ]);
}

// Update Student
function wp_handle_update_student($request){

    global $wpdb;
    $tableName = $wpdb->prefix . "students";
    $student_id = $request->get_param("id");

    if (!empty($student_id)){
        $studentData = $wpdb->get_row("SELECT * FROM {$tableName} WHERE id = {$student_id}", ARRAY_A);
        // Student Exists
        if(!empty($studentData)){
            $wpdb->update($tableName, [
                "name" => $request->get_param("name") ?? $studentData["name"],
                "email" => $request->get_param("email") ?? $studentData["email"],
                "phone_no" => $request->get_param("phone_no") ?? $studentData["phone_no"]
            ],[
                "id" => $student_id
            ]);
        

            return rest_ensure_response([
                "status" => true,
                "message" => "Data Updated"
            ]);
        }else {
            return rest_ensure_response([
                "status"  => false,
                "message" => "Student not found"
            ]);
        }

    }else{
        return rest_ensure_response([
            "status" => false,
            "message" => "Student ID must be required in URL"
        ]);
    }
}

// Delete Data
function wp_handle_student_delete($request){

    global $wpdb;
    $tableName = $wpdb->prefix . "students";
    
    $student_id = $request->get_param("id");

    $studentData = $wpdb->get_row("SELECT * FROM {$tableName} WHERE id = {$student_id}", ARRAY_A);

    if(!empty($studentData)){

        $wpdb->delete($tableName, [
            "id" => $student_id
        ]);

        return rest_ensure_response([
            "status" => true,
            "message" => "Data Deleted"
        ]);
    }else{
        return rest_ensure_response([
            "status" => false,
            "message" => "Failed to get Student Data"
        ]);
    }
}