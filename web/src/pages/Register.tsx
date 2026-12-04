import { zodResolver } from "@hookform/resolvers/zod";
import { useState } from "react";
import { useForm } from "react-hook-form";
import { Link, Navigate } from "react-router-dom";
import { z } from "zod";
import { ApiError } from "../api/clinet";
import { useAuth } from "../auth/useAuth";
import FormField from "../components/ui/FormField";
import { buttonClass, inputClass } from "../components/ui/styles";

const schema = z.object({
  name: z.string().min(1, "Enter your name"),
  email: z.string().email("Enter a valid email address"),
  password: z.string().min(8, "Use at least 8 characters"),
  account_type: z.enum(["individual", "organization"]),
});

type FormValues = z.infer<typeof schema>;

export default function Register() {
  const { state, register: registerUser } = useAuth();
  const [formError, setFormError] = useState<string | null>(null);

  const {
    register,
    handleSubmit,
    setError,
    formState: { errors, isSubmitting },
  } = useForm<FormValues>({
    resolver: zodResolver(schema),
    defaultValues: { account_type: "individual" },
  });

  if (state.status === "signedIn") return <Navigate to="/dashboard" replace />;

  const onSubmit = async (values: FormValues) => {
    setFormError(null);
    try {
      await registerUser(values);
    } catch (error) {
      if (error instanceof ApiError && error.status === 422) {
        for (const [field, messages] of Object.entries(error.fieldErrors)) {
          if (field in values) setError(field as keyof FormValues, { message: messages[0] });
        }
        return;
      }
      setFormError(
        error instanceof ApiError ? error.message : "Could not reach the server. Is the API running?",
      );
    }
  };

  return (
    <div className="mx-auto max-w-md rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
      <h1 className="mb-6 text-2xl font-bold">Create your account</h1>

      <form onSubmit={handleSubmit(onSubmit)} noValidate className="space-y-4">
        <FormField label="Name" htmlFor="name" error={errors.name?.message}>
          <input id="name" type="text" autoComplete="name" className={inputClass} {...register("name")} />
        </FormField>

        <FormField label="Email" htmlFor="email" error={errors.email?.message}>
          <input id="email" type="email" autoComplete="email" className={inputClass} {...register("email")} />
        </FormField>

        <FormField label="Password" htmlFor="password" error={errors.password?.message}>
          <input
            id="password"
            type="password"
            autoComplete="new-password"
            className={inputClass}
            {...register("password")}
          />
        </FormField>

        <FormField label="I am signing up as" htmlFor="account_type" error={errors.account_type?.message}>
          <select id="account_type" className={inputClass} {...register("account_type")}>
            <option value="individual">An individual</option>
            <option value="organization">An organization</option>
          </select>
        </FormField>

        {formError && (
          <p role="alert" className="rounded-md bg-red-50 p-3 text-sm text-red-700">
            {formError}
          </p>
        )}

        <button type="submit" disabled={isSubmitting} className={buttonClass}>
          {isSubmitting ? "Creating account..." : "Sign up"}
        </button>
      </form>

      <p className="mt-4 text-sm text-slate-600">
        Already have an account?{" "}
        <Link to="/login" className="text-indigo-600 hover:underline">
          Log in
        </Link>
      </p>
    </div>
  );
}