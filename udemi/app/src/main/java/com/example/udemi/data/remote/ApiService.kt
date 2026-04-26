package com.example.udemi.data.remote

import com.example.udemi.data.remote.dto.AuthResponse
import com.example.udemi.data.remote.dto.AvatarUploadResponse
import com.example.udemi.data.remote.dto.CertificateResponse
import com.example.udemi.data.remote.dto.CompleteLessonResponse
import com.example.udemi.data.remote.dto.CourseDetailResponse
import com.example.udemi.data.remote.dto.CoursesResponse
import com.example.udemi.data.remote.dto.EnrollResponse
import com.example.udemi.data.remote.dto.LessonResponse
import com.example.udemi.data.remote.dto.LoginRequest
import com.example.udemi.data.remote.dto.MeResponse
import com.example.udemi.data.remote.dto.MessageResponse
import com.example.udemi.data.remote.dto.RegisterRequest
import com.example.udemi.data.remote.dto.ReviewRequest
import com.example.udemi.data.remote.dto.ReviewResponse
import com.example.udemi.data.remote.dto.StudentCertificatesResponseDto
import com.example.udemi.data.remote.dto.StudentCourseDetailResponseDto
import com.example.udemi.data.remote.dto.StudentEnrollmentsResponseDto
import com.example.udemi.data.remote.dto.UpdatePasswordRequest
import com.example.udemi.data.remote.dto.UpdateProfileRequest
import okhttp3.MultipartBody
import retrofit2.Response
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.Header
import retrofit2.http.Multipart
import retrofit2.http.POST
import retrofit2.http.PUT
import retrofit2.http.Part
import retrofit2.http.Path

interface ApiService {

    @POST("api/v1/register")
    suspend fun register(
        @Body body: RegisterRequest
    ): Response<AuthResponse>

    @POST("api/v1/login")
    suspend fun login(
        @Body body: LoginRequest
    ): Response<AuthResponse>

    @POST("api/v1/logout")
    suspend fun logout(
        @Header("Authorization") bearerToken: String
    ): Response<MessageResponse>

    @GET("api/v1/me")
    suspend fun me(
        @Header("Authorization") bearerToken: String
    ): Response<MeResponse>

    @PUT("api/v1/me")
    suspend fun updateProfile(
        @Header("Authorization") bearerToken: String,
        @Body body: UpdateProfileRequest
    ): Response<MeResponse>

    @PUT("api/v1/me/password")
    suspend fun updatePassword(
        @Header("Authorization") bearerToken: String,
        @Body body: UpdatePasswordRequest
    ): Response<MessageResponse>

    @Multipart
    @POST("api/v1/me/avatar")
    suspend fun uploadAvatar(
        @Header("Authorization") bearerToken: String,
        @Part avatar: MultipartBody.Part
    ): Response<AvatarUploadResponse>

    @GET("api/v1/courses")
    suspend fun getCourses(): Response<CoursesResponse>

    @GET("api/v1/courses/{id}")
    suspend fun getCourseDetail(
        @Path("id") id: Long
    ): Response<CourseDetailResponse>

    @GET("api/v1/student/enrollments")
    suspend fun getStudentEnrollments(
        @Header("Authorization") bearerToken: String
    ): Response<StudentEnrollmentsResponseDto>

    @GET("api/v1/student/certificates")
    suspend fun getStudentCertificates(
        @Header("Authorization") bearerToken: String
    ): Response<StudentCertificatesResponseDto>

    @GET("api/v1/student/courses/{course}")
    suspend fun getStudentCourseDetail(
        @Header("Authorization") bearerToken: String,
        @Path("course") courseId: Long
    ): Response<StudentCourseDetailResponseDto>

    @POST("api/v1/student/courses/{course}/enroll")
    suspend fun enrollCourse(
        @Header("Authorization") bearerToken: String,
        @Path("course") courseId: Long
    ): Response<EnrollResponse>

    @GET("api/v1/student/courses/{course}/lessons/{lesson}")
    suspend fun getLesson(
        @Header("Authorization") bearerToken: String,
        @Path("course") courseId: Long,
        @Path("lesson") lessonId: Long
    ): Response<LessonResponse>

    @POST("api/v1/student/courses/{course}/lessons/{lesson}/complete")
    suspend fun completeLesson(
        @Header("Authorization") bearerToken: String,
        @Path("course") courseId: Long,
        @Path("lesson") lessonId: Long
    ): Response<CompleteLessonResponse>

    @POST("api/v1/student/courses/{course}/review")
    suspend fun submitReview(
        @Header("Authorization") bearerToken: String,
        @Path("course") courseId: Long,
        @Body body: ReviewRequest
    ): Response<ReviewResponse>

    @GET("api/v1/student/courses/{course}/certificate")
    suspend fun getCertificate(
        @Header("Authorization") bearerToken: String,
        @Path("course") courseId: Long
    ): Response<CertificateResponse>

    @GET("api/v1/student/courses/{course}/certificate")
    suspend fun getCourseCertificate(
        @Header("Authorization") bearerToken: String,
        @Path("course") courseId: Long
    ): Response<CertificateResponse>
}