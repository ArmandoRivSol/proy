package com.example.udemi.data.repository

import com.example.udemi.data.remote.ApiService
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.remote.dto.CertificateResponse
import com.example.udemi.data.remote.dto.CompleteLessonResponse
import com.example.udemi.data.remote.dto.EnrollResponse
import com.example.udemi.data.remote.dto.LessonResponse
import com.example.udemi.data.remote.dto.ReviewRequest
import com.example.udemi.data.remote.dto.ReviewResponse
import com.example.udemi.data.remote.dto.StudentCertificateDto
import com.example.udemi.data.remote.dto.StudentCourseDetailResponseDto
import com.example.udemi.data.remote.dto.StudentEnrollmentDto
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext

class StudentRepository(
    private val api: ApiService = RetrofitProvider.api
) {

    suspend fun getEnrollments(
        token: String
    ): Result<List<StudentEnrollmentDto>> = withContext(Dispatchers.IO) {
        try {
            val response = api.getStudentEnrollments(
                bearerToken = bearer(token)
            )

            if (response.isSuccessful) {
                Result.success(response.body()?.enrollments.orEmpty())
            } else {
                Result.failure(Exception(errorMessage(response.code(), "No se pudieron cargar tus cursos.")))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getCertificates(
        token: String
    ): Result<List<StudentCertificateDto>> = withContext(Dispatchers.IO) {
        try {
            val response = api.getStudentCertificates(
                bearerToken = bearer(token)
            )

            if (response.isSuccessful) {
                Result.success(response.body()?.certificates.orEmpty())
            } else {
                Result.failure(Exception(errorMessage(response.code(), "No se pudieron cargar tus certificados.")))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getStudentCourseDetail(
        token: String,
        courseId: Long
    ): Result<StudentCourseDetailResponseDto> = withContext(Dispatchers.IO) {
        try {
            val response = api.getStudentCourseDetail(
                bearerToken = bearer(token),
                courseId = courseId
            )

            if (response.isSuccessful) {
                val body = response.body()

                if (body != null) {
                    Result.success(body)
                } else {
                    Result.failure(Exception("La respuesta del curso llegó vacía."))
                }
            } else {
                Result.failure(Exception(errorMessage(response.code(), "No se pudo cargar el curso.")))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun enrollCourse(
        token: String,
        courseId: Long
    ): Result<EnrollResponse> = withContext(Dispatchers.IO) {
        try {
            val response = api.enrollCourse(
                bearerToken = bearer(token),
                courseId = courseId
            )

            if (response.isSuccessful) {
                val body = response.body()

                if (body != null) {
                    Result.success(body)
                } else {
                    Result.failure(Exception("La respuesta de inscripción llegó vacía."))
                }
            } else {
                Result.failure(Exception(errorMessage(response.code(), "No se pudo realizar la inscripción.")))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getLesson(
        token: String,
        courseId: Long,
        lessonId: Long
    ): Result<LessonResponse> = withContext(Dispatchers.IO) {
        try {
            val response = api.getLesson(
                bearerToken = bearer(token),
                courseId = courseId,
                lessonId = lessonId
            )

            if (response.isSuccessful) {
                val body = response.body()

                if (body != null) {
                    Result.success(body)
                } else {
                    Result.failure(Exception("La respuesta de la lección llegó vacía."))
                }
            } else {
                Result.failure(Exception(errorMessage(response.code(), "No se pudo cargar la lección.")))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun completeLesson(
        token: String,
        courseId: Long,
        lessonId: Long
    ): Result<CompleteLessonResponse> = withContext(Dispatchers.IO) {
        try {
            val response = api.completeLesson(
                bearerToken = bearer(token),
                courseId = courseId,
                lessonId = lessonId
            )

            if (response.isSuccessful) {
                val body = response.body()

                if (body != null) {
                    Result.success(body)
                } else {
                    Result.failure(Exception("La respuesta de completar lección llegó vacía."))
                }
            } else {
                Result.failure(Exception(errorMessage(response.code(), "No se pudo completar la lección.")))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun submitReview(
        token: String,
        courseId: Long,
        rating: Int,
        comment: String
    ): Result<ReviewResponse> = withContext(Dispatchers.IO) {
        try {
            val response = api.submitReview(
                bearerToken = bearer(token),
                courseId = courseId,
                body = ReviewRequest(
                    rating = rating,
                    comment = comment
                )
            )

            if (response.isSuccessful) {
                val body = response.body()

                if (body != null) {
                    Result.success(body)
                } else {
                    Result.failure(Exception("La respuesta de la reseña llegó vacía."))
                }
            } else {
                Result.failure(Exception(errorMessage(response.code(), "No se pudo enviar la reseña.")))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getCertificate(
        token: String,
        courseId: Long
    ): Result<CertificateResponse> = withContext(Dispatchers.IO) {
        try {
            val response = api.getCertificate(
                bearerToken = bearer(token),
                courseId = courseId
            )

            if (response.isSuccessful) {
                val body = response.body()

                if (body != null) {
                    Result.success(body)
                } else {
                    Result.failure(Exception("La respuesta del certificado llegó vacía."))
                }
            } else {
                Result.failure(Exception(errorMessage(response.code(), "No se pudo cargar el certificado.")))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    private fun bearer(token: String): String {
        return if (token.startsWith("Bearer ")) {
            token
        } else {
            "Bearer $token"
        }
    }

    private fun errorMessage(code: Int, defaultMessage: String): String {
        return when (code) {
            401 -> "Sesión expirada. Inicia sesión nuevamente."
            403 -> "No tienes permisos para realizar esta acción."
            404 -> "Recurso no encontrado."
            422 -> "Datos inválidos enviados al servidor."
            500 -> "Error interno del servidor."
            else -> "$defaultMessage Código: $code"
        }
    }
}