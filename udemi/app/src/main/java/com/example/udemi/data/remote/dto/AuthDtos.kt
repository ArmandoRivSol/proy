package com.example.udemi.data.remote.dto

data class RegisterRequest(
    val name: String,
    val email: String,
    val password: String,
    val password_confirmation: String,
    val device_name: String = "android"
)

data class LoginRequest(
    val email: String,
    val password: String,
    val device_name: String = "android"
)

data class UserDto(
    val id: Long,
    val name: String,
    val email: String,
    val role: String,
    val specialty: String? = null,
    val theme: String? = null,
    val avatar_url: String? = null
)

data class AuthResponse(
    val message: String,
    val token: String,
    val token_type: String,
    val expires_at: String? = null,
    val user: UserDto
)

data class MeResponse(
    val user: UserDto
)

data class MessageResponse(
    val message: String
)

data class AvatarUploadResponse(
    val message: String,
    val user: UserDto
)