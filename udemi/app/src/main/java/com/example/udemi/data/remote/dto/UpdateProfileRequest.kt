package com.example.udemi.data.remote.dto

data class UpdateProfileRequest(
    val name: String,
    val email: String,
    val theme: String? = null
)