package com.example.udemi.data.repository

import android.content.Context
import android.net.Uri
import android.graphics.Bitmap
import android.graphics.BitmapFactory
import java.io.ByteArrayOutputStream
import com.example.udemi.data.local.SessionData
import com.example.udemi.data.local.SessionPreferences
import com.example.udemi.data.remote.ApiService
import com.example.udemi.data.remote.dto.LoginRequest
import com.example.udemi.data.remote.dto.RegisterRequest
import com.example.udemi.data.remote.dto.UpdatePasswordRequest
import com.example.udemi.data.remote.dto.UpdateProfileRequest
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.first
import okhttp3.MediaType.Companion.toMediaTypeOrNull
import okhttp3.MultipartBody
import okhttp3.RequestBody.Companion.asRequestBody
import java.io.File
import java.io.FileOutputStream

class AuthRepository(
    private val api: ApiService,
    private val sessionPreferences: SessionPreferences,
    private val context: Context
) {
    val sessionFlow: Flow<SessionData> = sessionPreferences.sessionFlow

    private fun parseError(raw: String?, fallback: String): Exception {
        return Exception(raw?.takeIf { it.isNotBlank() } ?: fallback)
    }

    private suspend fun requireToken(): String {
        val token = sessionPreferences.sessionFlow.first().token
        if (token.isNullOrBlank()) throw Exception("Sesión no encontrada")
        return "Bearer $token"
    }

    suspend fun register(
        name: String,
        email: String,
        password: String,
        confirmPassword: String
    ): Result<Unit> {
        return try {
            val response = api.register(
                RegisterRequest(
                    name = name,
                    email = email,
                    password = password,
                    password_confirmation = confirmPassword
                )
            )

            if (response.isSuccessful) {
                val body = response.body() ?: return Result.failure(Exception("Respuesta vacía"))
                sessionPreferences.saveSession(
                    token = body.token,
                    userId = body.user.id,
                    userName = body.user.name,
                    userEmail = body.user.email,
                    role = body.user.role,
                    avatarUrl = body.user.avatar_url
                )
                Result.success(Unit)
            } else {
                Result.failure(parseError(response.errorBody()?.string(), "Error al registrar"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun login(
        email: String,
        password: String
    ): Result<Unit> {
        return try {
            val response = api.login(
                LoginRequest(
                    email = email,
                    password = password
                )
            )

            if (response.isSuccessful) {
                val body = response.body() ?: return Result.failure(Exception("Respuesta vacía"))
                sessionPreferences.saveSession(
                    token = body.token,
                    userId = body.user.id,
                    userName = body.user.name,
                    userEmail = body.user.email,
                    role = body.user.role,
                    avatarUrl = body.user.avatar_url
                )
                Result.success(Unit)
            } else {
                Result.failure(parseError(response.errorBody()?.string(), "Error al iniciar sesión"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getMe(): Result<SessionData> {
        return try {
            val response = api.me(requireToken())

            if (response.isSuccessful) {
                val user = response.body()?.user ?: return Result.failure(Exception("Usuario vacío"))
                val currentToken = sessionPreferences.sessionFlow.first().token.orEmpty()

                sessionPreferences.saveSession(
                    token = currentToken,
                    userId = user.id,
                    userName = user.name,
                    userEmail = user.email,
                    role = user.role,
                    avatarUrl = user.avatar_url
                )

                Result.success(
                    SessionData(
                        token = currentToken,
                        userId = user.id,
                        userName = user.name,
                        userEmail = user.email,
                        role = user.role,
                        avatarUrl = user.avatar_url
                    )
                )
            } else {
                Result.failure(parseError(response.errorBody()?.string(), "No se pudo cargar el perfil"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun updateProfile(
        name: String,
        email: String,
        theme: String?
    ): Result<Unit> {
        return try {
            val token = requireToken()
            val response = api.updateProfile(
                bearerToken = token,
                body = UpdateProfileRequest(
                    name = name,
                    email = email,
                    theme = theme
                )
            )

            if (response.isSuccessful) {
                val user = response.body()?.user ?: return Result.failure(Exception("Usuario vacío"))
                val currentToken = sessionPreferences.sessionFlow.first().token.orEmpty()

                sessionPreferences.saveSession(
                    token = currentToken,
                    userId = user.id,
                    userName = user.name,
                    userEmail = user.email,
                    role = user.role,
                    avatarUrl = user.avatar_url
                )
                Result.success(Unit)
            } else {
                Result.failure(parseError(response.errorBody()?.string(), "No se pudo actualizar el perfil"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun uploadAvatar(uri: Uri): Result<Unit> {
        return try {
            val token = requireToken()
            val file = uriToFile(uri)

            val requestBody = file.asRequestBody("image/*".toMediaTypeOrNull())
            val part = MultipartBody.Part.createFormData("avatar", file.name, requestBody)

            val response = api.uploadAvatar(
                bearerToken = token,
                avatar = part
            )

            if (response.isSuccessful) {
                val user = response.body()?.user ?: return Result.failure(Exception("Usuario vacío"))
                val currentToken = sessionPreferences.sessionFlow.first().token.orEmpty()

                sessionPreferences.saveSession(
                    token = currentToken,
                    userId = user.id,
                    userName = user.name,
                    userEmail = user.email,
                    role = user.role,
                    avatarUrl = user.avatar_url
                )
                Result.success(Unit)
            } else {
                Result.failure(parseError(response.errorBody()?.string(), "No se pudo subir el avatar"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun updatePassword(
        currentPassword: String,
        newPassword: String,
        confirmPassword: String
    ): Result<Unit> {
        return try {
            val response = api.updatePassword(
                bearerToken = requireToken(),
                body = UpdatePasswordRequest(
                    current_password = currentPassword,
                    password = newPassword,
                    password_confirmation = confirmPassword
                )
            )

            if (response.isSuccessful) {
                Result.success(Unit)
            } else {
                Result.failure(parseError(response.errorBody()?.string(), "No se pudo cambiar la contraseña"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun logout(token: String?): Result<Unit> {
        return try {
            if (!token.isNullOrBlank()) {
                api.logout("Bearer $token")
            }
            sessionPreferences.clearSession()
            Result.success(Unit)
        } catch (_: Exception) {
            sessionPreferences.clearSession()
            Result.success(Unit)
        }
    }

    private fun uriToFile(uri: Uri): File {
        val inputStream = context.contentResolver.openInputStream(uri)
            ?: throw Exception("No se pudo leer la imagen")

        val bitmap = inputStream.use { input ->
            BitmapFactory.decodeStream(input)
        } ?: throw Exception("La imagen seleccionada no es válida")

        val file = File.createTempFile("avatar_", ".jpg", context.cacheDir)

        var quality = 85
        var imageBytes: ByteArray

        do {
            val outputStream = ByteArrayOutputStream()

            bitmap.compress(
                Bitmap.CompressFormat.JPEG,
                quality,
                outputStream
            )

            imageBytes = outputStream.toByteArray()
            quality -= 10

        } while (imageBytes.size > 1_900_000 && quality > 30)

        FileOutputStream(file).use { output ->
            output.write(imageBytes)
        }

        if (file.length() > 2_048_000) {
            throw Exception("La imagen sigue siendo demasiado pesada. Elige una imagen más pequeña.")
        }

        return file
    }
}