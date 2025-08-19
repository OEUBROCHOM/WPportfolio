# Curve25519 Data Structures

These are PHP implementation of the [structs used in the ref10 curve25519 code](https://github.com/jedisct1/libsodium/blob/master/src/libsodium/include/sodium/private/curve25519_ref10.h).


Table: wp_student

APIs

-> List All students (get)
-> Create Student (Post) [name, email, phone_number]
-> Update Student (Put) [id-URL, (name, email, phone_no)-> Body, json]
-> Delete Student (DELETE) [id-URL]