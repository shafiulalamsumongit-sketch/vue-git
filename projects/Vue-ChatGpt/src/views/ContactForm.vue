<template>
  <div class="max-w-3xl mx-auto p-6 bg-white shadow-lg rounded-xl">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">
      Contact Form
    </h2>

    <form @submit.prevent="handleSubmit" class="space-y-5">

      <!-- Full Name -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Full Name *</label>
        <input
          v-model="form.fullName"
          type="text"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <p class="text-red-500 text-sm mt-1">{{ errors.fullName }}</p>
      </div>

      <!-- Email -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Email *</label>
        <input
          v-model="form.email"
          type="email"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <p class="text-red-500 text-sm mt-1">{{ errors.email }}</p>
      </div>

      <!-- Phone -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Phone *</label>
        <input
          v-model="form.phone"
          type="text"
          placeholder="01XXXXXXXXX"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <p class="text-red-500 text-sm mt-1">{{ errors.phone }}</p>
      </div>

      <!-- Subject -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Subject *</label>
        <select
          v-model="form.subject"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="">Select Subject</option>
          <option>Support</option>
          <option>Sales</option>
          <option>Feedback</option>
          <option>Other</option>
        </select>
        <p class="text-red-500 text-sm mt-1">{{ errors.subject }}</p>
      </div>

      <!-- Message -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">
          Message * ({{ form.message.length }}/500)
        </label>
        <textarea
          v-model="form.message"
          rows="5"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        ></textarea>
        <p class="text-red-500 text-sm mt-1">{{ errors.message }}</p>
      </div>

      <!-- Company -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Company</label>
        <input
          v-model="form.company"
          type="text"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
      </div>

      <!-- Website -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Website</label>
        <input
          v-model="form.website"
          type="text"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <p class="text-red-500 text-sm mt-1">{{ errors.website }}</p>
      </div>

      <!-- Gender -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Gender</label>
        <div class="flex gap-4 text-gray-700">
          <label><input type="radio" value="Male" v-model="form.gender" /> Male</label>
          <label><input type="radio" value="Female" v-model="form.gender" /> Female</label>
          <label><input type="radio" value="Other" v-model="form.gender" /> Other</label>
        </div>
      </div>

      <!-- DOB -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Date of Birth</label>
        <input
          v-model="form.dob"
          type="date"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
      </div>

      <!-- Country -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">Country</label>
        <select
          v-model="form.country"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option>Bangladesh</option>
          <option>India</option>
          <option>USA</option>
          <option>UK</option>
        </select>
      </div>

      <!-- Contact Method -->
      <div>
        <label class="block mb-1 font-medium text-gray-700">
          Preferred Contact Method
        </label>
        <div class="flex gap-4 text-gray-700">
          <label>
            <input type="checkbox" value="Email" v-model="form.contactMethod" />
            Email
          </label>
          <label>
            <input type="checkbox" value="Phone" v-model="form.contactMethod" />
            Phone
          </label>
        </div>
      </div>

      <!-- Terms -->
      <div class="flex items-center gap-2">
        <input type="checkbox" v-model="form.agree" />
        <span class="text-gray-700">I agree to terms & conditions *</span>
      </div>
      <p class="text-red-500 text-sm">{{ errors.agree }}</p>

      <!-- Buttons -->
      <div class="flex gap-3 pt-2">
        <button
          type="submit"
          :disabled="loading"
          class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg disabled:opacity-50"
        >
          {{ loading ? "Submitting..." : "Submit" }}
        </button>

        <button
          type="button"
          @click="resetForm"
          class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg"
        >
          Reset
        </button>
      </div>

      <!-- Success Message -->
      <p v-if="success" class="text-green-600 font-medium mt-3">
        Form submitted successfully!
      </p>

    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";

const loading = ref(false);
const success = ref(false);

const form = reactive({
  fullName: "",
  email: "",
  phone: "",
  subject: "",
  message: "",
  company: "",
  website: "",
  gender: "",
  dob: "",
  country: "Bangladesh",
  contactMethod: [],
  agree: false,
});

const errors = reactive({});

const validateEmail = (email) =>
  /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

const validatePhone = (phone) =>
  /^01[0-9]{9}$/.test(phone);

const validateURL = (url) =>
  url === "" || /^(https?:\/\/)?([\w\-])+\.{1}([a-zA-Z]{2,63})([\/\w\-]*)*\/?$/.test(url);

const validate = () => {
  Object.keys(errors).forEach(k => delete errors[k]);

  if (!form.fullName || form.fullName.length < 3) {
    errors.fullName = "Name must be at least 3 characters";
  }

  if (!form.email || !validateEmail(form.email)) {
    errors.email = "Valid email required";
  }

  if (!form.phone || !validatePhone(form.phone)) {
    errors.phone = "Phone must be 01XXXXXXXXX";
  }

  if (!form.subject) {
    errors.subject = "Subject is required";
  }

  if (!form.message || form.message.length < 10 || form.message.length > 500) {
    errors.message = "Message must be 10–500 characters";
  }

  if (!validateURL(form.website)) {
    errors.website = "Invalid URL";
  }

  if (!form.agree) {
    errors.agree = "You must accept terms";
  }

  return Object.keys(errors).length === 0;
};

const handleSubmit = () => {
  if (!validate()) return;

  loading.value = true;
  success.value = false;

  setTimeout(() => {
    loading.value = false;
    success.value = true;

    localStorage.setItem("contactForm", JSON.stringify(form));

    resetForm(false);
  }, 1200);
};

const resetForm = (clearSuccess = true) => {
  form.fullName = "";
  form.email = "";
  form.phone = "";
  form.subject = "";
  form.message = "";
  form.company = "";
  form.website = "";
  form.gender = "";
  form.dob = "";
  form.country = "Bangladesh";
  form.contactMethod = [];
  form.agree = false;

  if (clearSuccess) success.value = false;
};
</script>