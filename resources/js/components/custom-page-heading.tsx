import { Link } from "@inertiajs/react";
import { type BreadcrumbItem } from "@/types";

interface CustomPageHeadingProps {
  heading: string;
  breadcrumbs: BreadcrumbItem[];
}

const CustomPageHeading = ({
  heading,
  breadcrumbs,
}: CustomPageHeadingProps) => {
  return (
    <div className="border-b border-[#e7eaec] page-heading px-[20px] py-[25px] bg-white">
      <h2 className="text-[24px] font-semibold uppercase">{heading}</h2>
      <ol className="custom-breadcrumb flex flex-1">
        {breadcrumbs.map((item) => (
          <li key={item.title}>
            <Link href={item.href}>{item.title}</Link>
          </li>
        ))}
      </ol>
    </div>
  );
};

export default CustomPageHeading;
