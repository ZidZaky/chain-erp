# 🔄 Prisma Migration Workflow

This is a quick reference guide for making changes to the database schema (e.g., adding a new table, adding a new column) after the initial setup is complete.

---

## 1. Start the Database

You cannot run a migration unless the database is running.

1.  Navigate to the `/infra` folder.
2.  Double-click the `local_infra_run.bat` file to start the PostgreSQL container.
3.  Keep this terminal window open.

---

## 2. Edit the Schema

Make your changes in the main Prisma schema file.

* **File:** `backend/prisma/schema.prisma`

**Example:** Let's say you want to add a new `Product` table. You would add this model to the file:

```prisma
// backend/prisma/schema.prisma

// ... (User model is here) ...

model Product {
  id        String   @id @default(uuid())
  name      String
  price     Float
  inStock   Boolean  @default(true)
  
  createdAt DateTime @default(now())
  updatedAt DateTime @updatedAt
}
```

## 3. Run the Migration Command
After saving your schema.prisma file, go to your backend terminal.

Run the prisma migrate dev command. Always give it a descriptive name so you know what changes it contains.
```bash
# Make sure you are in the /backend folder

# Replace 'added-product-table' with a short description of YOUR change
pnpm exec prisma migrate dev --name added-product-table
```

Prisma will analyze the changes and ask you to confirm. Type y and press Enter.

## 4. (Automatic) Update the Client
The migrate dev command automatically does two things:
* Applies the changes to the database.
* Runs prisma generate in the background.

This "generate" step is what updates the @prisma/client library. Now, TypeScript and your NestJS services will automatically know about the new Product model.

5. Use Your New Model
You are done! You can now immediately use your new models in any NestJS service.

Example:
```typescript
// in some-product.service.ts
import { PrismaService } from '../prisma/prisma.service';

constructor(private prisma: PrismaService) {}

async createNewProduct() {
  // 'product' is now available on the prisma client!
  return this.prisma.product.create({
    data: {
      name: "Fuboru Hammer",
      price: 15.99
    }
  });
}
```