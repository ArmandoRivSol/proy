package com.example.udemi.data.remote.dto

data class UpdatePasswordRequest(
    val current_password: String,
    val password: String,
    val password_confirmation: String
)